<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('knowledge_items')) {
            Schema::create('knowledge_items', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->nullable()->index();
                $table->text('excerpt')->nullable();
                $table->longText('body')->nullable();
                $table->string('image', 500)->nullable();
                $table->string('link', 500)->nullable();
                $table->date('event_date')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->boolean('is_published')->default(true);
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        }

        $items = [
            ['title' => 'دليل خدمات الجالية الإلكترونية', 'excerpt' => 'تعرف على الخدمات الرقمية المتاحة لأبناء الجالية وكيفية الاستفادة منها.', 'body' => 'مقال تعريفي يشرح خطوات استخدام خدمات المنصة، وطريقة الوصول إلى الأقسام المختلفة، وأهم النصائح للحصول على تجربة أفضل.', 'image' => '/knowledge-guide.png'],
            ['title' => 'فرص التعليم والتطوير', 'excerpt' => 'مصادر مختارة لدعم الطلاب والمهنيين وبرامج التدريب.', 'body' => 'يجمع هذا المحتوى روابط ومعلومات حول فرص التدريب والتعليم والمنح والدورات المتاحة لأبناء الجالية.', 'image' => '/knowledge-education.png'],
            ['title' => 'المبادرات المجتمعية', 'excerpt' => 'كيف تشارك في المبادرات وتحوّل الأفكار إلى أثر حقيقي.', 'body' => 'تعرف على آلية اقتراح المبادرات، مراحل مراجعتها، وطريقة الانضمام إلى فرق العمل التطوعية.', 'image' => '/knowledge-initiatives.png'],
        ];

        foreach ($items as $item) {
            DB::table('knowledge_items')->updateOrInsert(
                ['slug' => Str::slug($item['title']) ?: md5($item['title'])],
                array_merge($item, [
                    'slug' => Str::slug($item['title']) ?: md5($item['title']),
                    'published_at' => now(),
                    'is_published' => true,
                    'metadata' => json_encode(['type' => 'article'], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }

    public function down(): void
    {
        // Keep content by default.
    }
};
