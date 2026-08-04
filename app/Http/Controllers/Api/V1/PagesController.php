<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PagesController extends Controller
{
    public function index(Request $request)
    {
        $query = SitePage::query()->orderBy('sort_order')->orderBy('id');

        if (! $request->user()) {
            $query->where('is_published', true);
        }

        return $query->paginate((int) $request->input('per_page', 20));
    }

    public function show(Request $request, $slug)
    {
        $page = SitePage::where('slug', $slug)->orWhere('path', '/'.ltrim($slug, '/'))->firstOrFail();
        abort_unless($request->user() || $page->is_published, 404);

        return $page;
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Str::slug($data['title'] ?? $data['path']);

        return response()->json(SitePage::create($data), 201);
    }

    public function update(Request $request, $id)
    {
        $page = SitePage::findOrFail($id);
        $page->update($this->validated($request, false));

        return $page;
    }

    public function destroy($id)
    {
        SitePage::findOrFail($id)->delete();

        return response()->noContent();
    }

    private function validated(Request $request, bool $creating = true)
    {
        return $request->validate([
            'path' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'slug' => 'nullable|string|max:255',
            'title' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'excerpt' => 'nullable|string',
            'body' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'images' => 'nullable|array',
            'links' => 'nullable|array',
            'metadata' => 'nullable|array',
            'sort_order' => 'nullable|integer',
            'is_published' => 'boolean',
        ]);
    }
}
