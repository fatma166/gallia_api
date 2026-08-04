<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class SubscriptionsController extends Controller
{
    public function index()
    {
        $table = DB::getSchemaBuilder()->hasTable('newsletter_subscriptions') ? 'newsletter_subscriptions' : 'subscriptions';
        $items = DB::table($table)->orderByDesc('id')->paginate(20);

        return view('admin.subscriptions.index', compact('items', 'table'));
    }

    public function destroy($id)
    {
        $table = DB::getSchemaBuilder()->hasTable('newsletter_subscriptions') ? 'newsletter_subscriptions' : 'subscriptions';
        DB::table($table)->where('id', $id)->delete();

        return back()->with('ok', 'تم حذف الاشتراك');
    }
}