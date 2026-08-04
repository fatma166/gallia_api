<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class ContentController extends Controller
{
    protected $model;
    protected $title;

    public function index()
    {
        return view('admin.content.index', [
            'items' => ($this->model)::orderByDesc('id')->paginate(15),
            'title' => $this->title,
            'resource' => request()->segment(2),
        ]);
    }

    public function create()
    {
        return view('admin.content.form', [
            'item' => new $this->model,
            'title' => $this->title,
            'resource' => request()->segment(2),
            'newsCategories' => NewsCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function edit($id)
    {
        return view('admin.content.form', [
            'item' => ($this->model)::findOrFail($id),
            'title' => $this->title,
            'resource' => request()->segment(2),
            'newsCategories' => NewsCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        ($this->model)::create($this->payload($request));
        return redirect()->route('admin.'.request()->segment(2).'.index')->with('ok', 'ØªÙ…Øª Ø§Ù„Ø¥Ø¶Ø§ÙØ©');
    }

    public function update(Request $request, $id)
    {
        ($this->model)::findOrFail($id)->update($this->payload($request));
        return redirect()->route('admin.'.request()->segment(2).'.index')->with('ok', 'ØªÙ… Ø§Ù„ØªØ­Ø¯ÙŠØ«');
    }

    public function destroy($id)
    {
        ($this->model)::findOrFail($id)->delete();
        return back()->with('ok', 'ØªÙ… Ø§Ù„Ø­Ø°Ù');
    }

    protected function payload(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'body' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
            'link' => 'nullable|string|max:500',
            'event_date' => 'nullable|date',
            'published_at' => 'nullable|date',
            'keywords' => 'nullable|string|max:1000',
            'category_id' => 'nullable|exists:news_categories,id',
            'read_count' => 'nullable|integer|min:0',
            'event_time' => 'nullable|string|max:100',
            'venue' => 'nullable|string|max:255',
            'attendees' => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:100',
            'contact_email' => 'nullable|email|max:255',
            'tracks' => 'nullable|string|max:5000',
            'additional_info' => 'nullable|string|max:2000',
            'cta_label' => 'nullable|string|max:100',
        ]);

        $resource = request()->segment(2);
        $data['is_published'] = $request->boolean('is_published');
        $slug = $data['slug'] ?: Str::slug($data['title']);
        $data['slug'] = $slug ?: strtolower(class_basename($this->model)).'-'.time();

        if ($request->hasFile('image')) {
            $data['image'] = '/storage/'.$request->file('image')->store('content', 'public');
        }

        $metadata = [];

        if ($resource === 'news') {
            $metadata['keywords'] = $this->lines($data['keywords'] ?? '');
            $data['is_marked'] = $request->boolean('is_marked');
            $data['read_count'] = (int) ($data['read_count'] ?? 0);
        } else {
            unset($data['category_id'], $data['read_count']);
        }

        if ($resource === 'events') {
            $metadata = array_filter([
                'time' => $data['event_time'] ?? null,
                'venue' => $data['venue'] ?? null,
                'attendees' => $data['attendees'] ?? null,
                'phone' => $data['contact_phone'] ?? null,
                'email' => $data['contact_email'] ?? null,
                'tracks' => $this->lines($data['tracks'] ?? ''),
                'additional_info' => $data['additional_info'] ?? null,
                'cta_label' => $data['cta_label'] ?? null,
            ], fn ($value) => is_array($value) ? count($value) > 0 : filled($value));
        }

        if ($metadata) {
            $data['metadata'] = $metadata;
        }

        unset($data['keywords'], $data['event_time'], $data['venue'], $data['attendees'], $data['contact_phone'], $data['contact_email'], $data['tracks'], $data['additional_info'], $data['cta_label']);

        return $data;
    }

    protected function lines(?string $value): array
    {
        return collect(preg_split('/[,ØŒ\n]+/u', (string) $value) ?: [])
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
