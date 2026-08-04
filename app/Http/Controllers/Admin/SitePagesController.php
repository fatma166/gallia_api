<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SitePagesController extends Controller
{
    public function index()
    {
        return view('admin.pages.index', ['items' => SitePage::orderBy('sort_order')->paginate(20)]);
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new SitePage()]);
    }

    public function edit($id)
    {
        return view('admin.pages.form', ['page' => SitePage::findOrFail($id)]);
    }

    public function store(Request $request)
    {
        SitePage::create($this->payload($request));

        return redirect()->route('admin.pages.index')->with('ok', 'تمت إضافة الصفحة');
    }

    public function update(Request $request, $id)
    {
        SitePage::findOrFail($id)->update($this->payload($request));

        return redirect()->route('admin.pages.index')->with('ok', 'تم تحديث الصفحة');
    }

    public function destroy($id)
    {
        SitePage::findOrFail($id)->delete();

        return back()->with('ok', 'تم حذف الصفحة');
    }

    private function payload(Request $request)
    {
        $data = $request->validate([
            'path' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'body' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug(trim($data['path'], '/') ?: 'home');
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
