<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class NewsController extends ContentApiController
{
    protected $model = News::class;

    public function index(Request $request)
    {
        $query = News::query()->with('category')->where('is_published', true);

        if ($request->filled('category') && $request->input('category') !== 'all') {
            $category = NewsCategory::where('slug', $request->input('category'))->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($builder) use ($search) {
                foreach ($this->searchableColumns() as $column) {
                    $builder->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        $perPage = min(max((int) $request->input('per_page', 6), 1), 50);

        return $query->orderByDesc('published_at')->orderByDesc('id')->paginate($perPage);
    }

    public function latest(Request $request)
    {
        $limit = min(max((int) $request->input('per_page', 5), 1), 12);

        return News::query()
            ->with('category')
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function mostRead(Request $request)
    {
        $limit = min(max((int) $request->input('per_page', 4), 1), 12);

        return News::query()
            ->with('category')
            ->where('is_published', true)
            ->orderByDesc('read_count')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function show(Request $request, $id)
    {
        $query = News::query()->with('category');
        if (! $request->user()) {
            $query->where('is_published', true);
        }

        $news = $query->where(fn ($builder) => $builder->where('id', $id)->orWhere('slug', $id))->firstOrFail();

        if (! $request->boolean('preview')) {
            $news->increment('read_count');
        }

        return $news->fresh('category');
    }

    public function related(Request $request, $id)
    {
        $current = News::query()
            ->where('is_published', true)
            ->where(fn ($query) => $query->where('id', $id)->orWhere('slug', $id))
            ->firstOrFail();

        $keywords = $this->keywordsFor($current);
        $columns = $this->searchableColumns();
        $limit = min(max((int) $request->input('per_page', 3), 1), 8);

        $query = News::query()
            ->with('category')
            ->where('is_published', true)
            ->where('id', '!=', $current->id);

        if ($current->category_id) {
            $query->orderByRaw('category_id = ? desc', [$current->category_id]);
        }

        if ($keywords && $columns) {
            $query->where(function ($builder) use ($keywords, $columns) {
                foreach ($keywords as $keyword) {
                    foreach ($columns as $column) {
                        $builder->orWhere($column, 'like', "%{$keyword}%");
                    }
                }
            });
        }

        $related = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        if ($related->count() < $limit) {
            $fallback = News::query()
                ->with('category')
                ->where('is_published', true)
                ->where('id', '!=', $current->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit($limit - $related->count())
                ->get();

            $related = $related->concat($fallback)->values();
        }

        return response()->json($related);
    }

    private function searchableColumns(): array
    {
        return collect(['title', 'title_ar', 'excerpt', 'summary_ar', 'body', 'details_ar', 'metadata'])
            ->filter(fn ($column) => Schema::hasColumn('news', $column))
            ->values()
            ->all();
    }

    private function keywordsFor(News $news): array
    {
        $metadata = is_array($news->metadata) ? $news->metadata : [];
        $rawKeywords = $metadata['keywords'] ?? $metadata['tags'] ?? '';
        $keywords = is_array($rawKeywords) ? $rawKeywords : (preg_split('/[,،\n]+/u', (string) $rawKeywords) ?: []);
        $titleWords = preg_split('/\s+/u', trim((string) ($news->title ?: ($news->title_ar ?? '')))) ?: [];

        return collect(array_merge($keywords, $titleWords))
            ->map(fn ($word) => trim((string) $word))
            ->filter(fn ($word) => function_exists('mb_strlen') ? mb_strlen($word) >= 3 : strlen($word) >= 3)
            ->unique()
            ->take(10)
            ->values()
            ->all();
    }
}
