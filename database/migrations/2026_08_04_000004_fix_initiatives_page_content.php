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
            ['slug' => 'initiatives'],
            [
                'path' => '/initiatives',
                'title' => 'مبادراتنا',
                'excerpt' => 'نحو مجتمع أفضل ومستقبل مشرق',
                'body' => 'نطلق ونشارك في مبادرات تنموية تهدف إلى تمكين أبناء الجالية السودانية وتحقيق التنمية المستدامة وخدمة المجتمع بروح التعاون والعطاء.',
                'is_published' => true,
                'sort_order' => 40,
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