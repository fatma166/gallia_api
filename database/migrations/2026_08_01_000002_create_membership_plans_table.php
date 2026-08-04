<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('membership_plans')) {
            Schema::create('membership_plans', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('price')->nullable();
                $table->string('period')->nullable();
                $table->string('tone')->default('light');
                $table->boolean('is_featured')->default(false);
                $table->string('badge')->nullable();
                $table->json('features')->nullable();
                $table->string('button_text')->default('اختر هذه الباقة');
                $table->string('button_url')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('membership_plans')->count() === 0) {
            foreach ([
                [
                    'name' => 'العضوية الداعمة',
                    'slug' => 'supporter',
                    'price' => '500 ريال',
                    'period' => 'سنويًا',
                    'tone' => 'gold',
                    'is_featured' => false,
                    'features' => ['جميع مزايا العضوية المميزة', 'خصومات من شركائنا حتى 30%', 'المشاركة في المبادرات التنموية', 'دعوة خاصة للفعاليات المميزة', 'شكر وتقدير في صفحة الداعمين'],
                    'sort_order' => 1,
                ],
                [
                    'name' => 'العضوية المميزة',
                    'slug' => 'premium',
                    'price' => '250 ريال',
                    'period' => 'سنويًا',
                    'tone' => 'blue',
                    'is_featured' => true,
                    'badge' => 'الأكثر اختيارًا',
                    'features' => ['جميع مزايا العضوية الأساسية', 'خصومات من شركائنا حتى 20%', 'المشاركة في البرامج التدريبية', 'أولوية في الخدمات والاستشارات', 'دعوات خاصة للفعاليات واللقاءات'],
                    'sort_order' => 2,
                ],
                [
                    'name' => 'العضوية الأساسية',
                    'slug' => 'basic',
                    'price' => '100 ريال',
                    'period' => 'سنويًا',
                    'tone' => 'light',
                    'is_featured' => false,
                    'features' => ['الوصول للخدمات الأساسية', 'الاشتراك في النشرة الإخبارية', 'المشاركة في الفعاليات العامة', 'عضوية في مجتمع الجالية'],
                    'sort_order' => 3,
                ],
            ] as $plan) {
                DB::table('membership_plans')->insert($plan + [
                    'button_text' => 'اختر هذه الباقة',
                    'button_url' => '/register',
                    'is_active' => true,
                    'features' => json_encode($plan['features'], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_plans');
    }
};
