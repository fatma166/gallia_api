<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestsController extends Controller
{
    public function messages()
    {
        $items = DB::table('contact_messages')->orderByDesc('id')->paginate(20);
        $counts = [
            'all' => DB::table('contact_messages')->count(),
            'new' => DB::table('contact_messages')->where('status', 'new')->count(),
            'read' => DB::table('contact_messages')->where('status', 'read')->count(),
            'replied' => DB::table('contact_messages')->where('status', 'replied')->count(),
        ];

        return view('admin.requests.messages', compact('items', 'counts'));
    }

    public function updateMessage(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:new,read,replied,closed',
            'admin_notes' => 'nullable|string',
        ]);

        DB::table('contact_messages')->where('id', $id)->update($data + ['updated_at' => now()]);

        return back()->with('ok', 'تم تحديث حالة الرسالة بنجاح');
    }

    public function destroyMessage(int $id)
    {
        DB::table('contact_messages')->where('id', $id)->delete();

        return back()->with('ok', 'تم حذف الرسالة بنجاح');
    }

    public function consultations()
    {
        return view('admin.requests.consultations', [
            'items' => DB::table('legal_consultations')->orderByDesc('id')->paginate(20),
        ]);
    }
}
