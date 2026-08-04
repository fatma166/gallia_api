<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $metrics = [
            ['label' => 'الخدمات', 'value' => $this->tableCount('services'), 'route' => 'admin.services.index', 'accent' => 'خدمة'],
            ['label' => 'الأخبار', 'value' => $this->tableCount('news'), 'route' => 'admin.news.index', 'accent' => 'خبر'],
            ['label' => 'الفعاليات', 'value' => $this->tableCount('events'), 'route' => 'admin.events.index', 'accent' => 'فعالية'],
            ['label' => 'المبادرات', 'value' => $this->tableCount('initiatives'), 'route' => 'admin.initiatives.index', 'accent' => 'مبادرة'],
            ['label' => 'الأعضاء', 'value' => $this->tableCount('users'), 'route' => null, 'accent' => 'عضو'],
            ['label' => 'الشركاء', 'value' => $this->tableCount('partners'), 'route' => 'admin.partners.index', 'accent' => 'شريك'],
            ['label' => 'رسائل جديدة', 'value' => $this->tableCount('contact_messages', ['status' => 'new']), 'route' => 'admin.messages', 'accent' => 'رسالة'],
            ['label' => 'اشتراكات النشرة', 'value' => $this->tableCount('subscriptions'), 'route' => 'admin.subscriptions.index', 'accent' => 'مشترك'],
            ['label' => 'تسجيلات الفعاليات', 'value' => $this->tableCount('event_registrations'), 'route' => 'admin.event-registrations.index', 'accent' => 'تسجيل'],
            ['label' => 'باقات العضوية', 'value' => $this->tableCount('membership_plans'), 'route' => 'admin.membership-plans.index', 'accent' => 'باقة'],
            ['label' => 'مركز المعرفة', 'value' => $this->tableCount('knowledge_items'), 'route' => 'admin.knowledge.index', 'accent' => 'مقال'],
            ['label' => 'صفحات الموقع', 'value' => $this->tableCount('site_pages'), 'route' => 'admin.pages.index', 'accent' => 'صفحة'],
        ];

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'recentMessages' => $this->recentRows('contact_messages', 6),
            'recentNews' => $this->recentRows('news', 5),
            'recentEvents' => $this->recentRows('events', 5),
        ]);
    }

    private function tableCount(string $table, array $where = []): int
    {
        if (!Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);

        foreach ($where as $column => $value) {
            if (Schema::hasColumn($table, $column)) {
                $query->where($column, $value);
            }
        }

        return (int) $query->count();
    }

    private function recentRows(string $table, int $limit)
    {
        if (!Schema::hasTable($table)) {
            return collect();
        }

        $query = DB::table($table);

        if (Schema::hasColumn($table, 'created_at')) {
            $query->orderByDesc('created_at');
        } else {
            $query->orderByDesc('id');
        }

        return $query->limit($limit)->get();
    }
}
