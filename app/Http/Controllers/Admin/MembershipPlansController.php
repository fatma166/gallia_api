<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MembershipPlansController extends Controller
{
    public function index()
    {
        $items = MembershipPlan::orderBy('sort_order')->orderByDesc('id')->paginate(20);
        return view('admin.membership-plans.index', compact('items'));
    }

    public function create()
    {
        return view('admin.membership-plans.form', ['item' => new MembershipPlan]);
    }

    public function store(Request $request)
    {
        MembershipPlan::create($this->payload($request));
        return redirect()->route('admin.membership-plans.index')->with('ok', 'تمت إضافة الباقة');
    }

    public function edit($id)
    {
        return view('admin.membership-plans.form', ['item' => MembershipPlan::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        MembershipPlan::findOrFail($id)->update($this->payload($request, $id));
        return redirect()->route('admin.membership-plans.index')->with('ok', 'تم تحديث الباقة');
    }

    public function destroy($id)
    {
        MembershipPlan::findOrFail($id)->delete();
        return back()->with('ok', 'تم حذف الباقة');
    }

    protected function payload(Request $request, $id = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('membership_plans', 'slug')->ignore($id)],
            'price' => ['nullable', 'string', 'max:100'],
            'period' => ['nullable', 'string', 'max:100'],
            'tone' => ['required', 'in:light,blue,gold'],
            'badge' => ['nullable', 'string', 'max:100'],
            'features' => ['nullable', 'string', 'max:5000'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['features'] = collect(preg_split('/[,،\n]+/u', (string) ($data['features'] ?? '')) ?: [])->map(fn ($item) => trim($item))->filter()->values()->all();
        $data['button_text'] = $data['button_text'] ?: 'اختر هذه الباقة';
        $data['button_url'] = $data['button_url'] ?: '/register';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
