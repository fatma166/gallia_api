<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_pages')) {
            return;
        }

        DB::table('site_pages')->updateOrInsert(
            ['slug' => 'news'],
            [
                'path' => '/news',
                'title' => 'الأخبار والمقالات',
                'excerpt' => 'اكتشف آخر الأخبار والمستجدات الخاصة بالجالية الإلكترونية.',
                'body' => 'صفحة ديناميكية لعرض أخبار الجالية من قاعدة البيانات مع التصنيفات والأكثر قراءة والبحث والتصفح.',
                'is_published' => true,
                'sort_order' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        // Keep page content.
    }
};