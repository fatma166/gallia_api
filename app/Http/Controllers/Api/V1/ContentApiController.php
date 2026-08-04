<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/** قاعدة مشتركة لواجهات إدارة المحتوى. كل صفحة تحدد النموذج الخاص بها فقط. */
abstract class ContentApiController extends Controller
{
    /** @var class-string<\Illuminate\Database\Eloquent\Model> */
    protected $model;

    public function index(Request $request)
    {
        $query = ($this->model)::query()->orderByDesc('id');
        if (! $request->user()) {
            $query->where('is_published', true);
        }

        return $query->paginate((int) $request->input('per_page', 12));
    }

    public function show(Request $request, $id)
    {
        $query = ($this->model)::query();
        if (! $request->user()) {
            $query->where('is_published', true);
        }

        return $query->findOrFail($id);
    }

    public function store(Request $request)
    {
        return response()->json(($this->model)::create($this->validated($request)), 201);
    }

    public function update(Request $request, $id)
    {
        $item = ($this->model)::findOrFail($id);
        $item->update($this->validated($request));

        return $item;
    }

    public function destroy($id)
    {
        ($this->model)::findOrFail($id)->delete();

        return response()->noContent();
    }

    protected function validated(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255', 'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string', 'body' => 'nullable|string',
            'image' => 'nullable|string|max:500', 'link' => 'nullable|string|max:500',
            'event_date' => 'nullable|date', 'published_at' => 'nullable|date',
            'is_published' => 'boolean', 'metadata' => 'nullable|array',
            'email' => 'nullable|email', 'phone' => 'nullable|string|max:50',
        ]);
    }
}
