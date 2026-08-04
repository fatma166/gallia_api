<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeStatistic;
use Illuminate\Http\Request;

class HomeStatisticsController extends Controller
{
    public function index()
    {
        return view('admin.statistics.index', [
            'items' => HomeStatistic::orderBy('sort_order')->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.statistics.form', ['item' => new HomeStatistic()]);
    }

    public function edit($id)
    {
        return view('admin.statistics.form', ['item' => HomeStatistic::findOrFail($id)]);
    }

    public function store(Request $request)
    {
        HomeStatistic::create($this->payload($request));

        return redirect()->route('admin.statistics.index')->with('ok', 'تمت إضافة الرقم');
    }

    public function update(Request $request, $id)
    {
        HomeStatistic::findOrFail($id)->update($this->payload($request));

        return redirect()->route('admin.statistics.index')->with('ok', 'تم تحديث الرقم');
    }

    public function destroy($id)
    {
        HomeStatistic::findOrFail($id)->delete();

        return back()->with('ok', 'تم حذف الرقم');
    }

    private function payload(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:150',
            'value' => 'required|string|max:50',
            'icon' => 'nullable|string|max:80',
            'sort_order' => 'nullable|integer',
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
