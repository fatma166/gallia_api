<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('news') || ! Schema::hasTable('news_categories')) {
            return;
        }

        $categoryId = DB::table('news_categories')->where('slug', 'community-news')->value('id')
            ?: DB::table('news_categories')->insertGetId([
                'name' => 'أخبار الجالية',
                'slug' => 'community-news',
                'icon' => '◇',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        DB::table('news')->whereNull('category_id')->update(['category_id' => $categoryId, 'updated_at' => now()]);

        DB::table('news')->whereNull('published_at')->update(['published_at' => now(), 'updated_at' => now()]);

        DB::table('news')->orderBy('id')->get(['id', 'title', 'slug'])->each(function ($item) {
            if (! trim((string) $item->slug)) {
                DB::table('news')->where('id', $item->id)->update([
                    'slug' => 'news-'.$item->id,
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        // Keep normalized news data.
    }
};