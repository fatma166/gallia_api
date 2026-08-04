<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('news_categories')) {
            Schema::create('news_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('icon')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('news')) {
            Schema::table('news', function (Blueprint $table) {
                if (! Schema::hasColumn('news', 'category_id')) {
                    $table->foreignId('category_id')->nullable()->after('id')->constrained('news_categories')->nullOnDelete();
                }
                if (! Schema::hasColumn('news', 'read_count')) {
                    $table->unsignedInteger('read_count')->default(0)->after('link');
                }
                if (! Schema::hasColumn('news', 'is_marked')) {
                    $table->boolean('is_marked')->default(false)->after('read_count');
                }
            });
        }

        if (Schema::hasTable('news_categories') && DB::table('news_categories')->count() === 0) {
            foreach ([
                ['name' => 'كل الأخبار', 'slug' => 'all', 'sort_order' => 0],
                ['name' => 'أخبار الجالية', 'slug' => 'community-news', 'sort_order' => 1],
                ['name' => 'الفعاليات', 'slug' => 'events', 'sort_order' => 2],
                ['name' => 'المبادرات', 'slug' => 'initiatives', 'sort_order' => 3],
                ['name' => 'التعليم', 'slug' => 'education', 'sort_order' => 4],
                ['name' => 'الصحة', 'slug' => 'health', 'sort_order' => 5],
                ['name' => 'الاقتصاد', 'slug' => 'economy', 'sort_order' => 6],
                ['name' => 'الثقافة', 'slug' => 'culture', 'sort_order' => 7],
            ] as $category) {
                DB::table('news_categories')->insert(array_merge($category, [
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('news')) {
            Schema::table('news', function (Blueprint $table) {
                if (Schema::hasColumn('news', 'category_id')) {
                    $table->dropConstrainedForeignId('category_id');
                }
                if (Schema::hasColumn('news', 'read_count')) {
                    $table->dropColumn('read_count');
                }
                if (Schema::hasColumn('news', 'is_marked')) {
                    $table->dropColumn('is_marked');
                }
            });
        }
        Schema::dropIfExists('news_categories');
    }
};
