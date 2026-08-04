<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NewsCategoriesController extends Controller
{
    public function index()
    {
        $items = NewsCategory::orderBy('sort_order')->orderByDesc('id')->paginate(20);
        return view('admin.news-categories.index', compact('items'));
    }

    public function create()
    {
        return view('admin.news-categories.form', ['item' => new NewsCategory]);
    }

    public function store(Request $request)
    {
        NewsCategory::create($this->payload($request));
        return redirect()->route('admin.news-categories.index')->with('ok', 'تمت إضافة التصنيف');
    }

    public function edit($id)
    {
        return view('admin.news-categories.form', ['item' => NewsCategory::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        NewsCategory::findOrFail($id)->update($this->payload($request, $id));
        return redirect()->route('admin.news-categories.index')->with('ok', 'تم تحديث التصنيف');
    }

    public function destroy($id)
    {
        NewsCategory::findOrFail($id)->delete();
        return back()->with('ok', 'تم حذف التصنيف');
    }

    protected function payload(Request $request, $id = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('news_categories', 'slug')->ignore($id)],
            'icon' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
