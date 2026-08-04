<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\KnowledgeItem;
use Illuminate\Http\Request;

class KnowledgeItemsController extends ContentApiController
{
    protected $model = KnowledgeItem::class;

    public function index(Request $request)
    {
        $query = KnowledgeItem::query()->where('is_published', true);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        return $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(min(max((int) $request->input('per_page', 9), 1), 50));
    }

    public function show(Request $request, $id)
    {
        $query = KnowledgeItem::query();
        if (! $request->user()) {
            $query->where('is_published', true);
        }

        return $query->where(fn ($builder) => $builder->where('id', $id)->orWhere('slug', $id))->firstOrFail();
    }
}
