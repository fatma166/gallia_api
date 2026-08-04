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
            ['slug' => 'terms'],
            [
                'path' => '/terms',
                'title' => 'الشروط والأحكام',
                'excerpt' => 'تعرف على الشروط والأحكام الخاصة باستخدام منصة الجالية الإلكترونية وخدمات العضوية.',
                'body' => "باستخدامك لمنصة الجالية الإلكترونية فإنك توافق على الالتزام بالشروط والأحكام الموضحة في هذه الصفحة.\n\n1. يجب استخدام المنصة للأغراض المشروعة فقط.\n2. يلتزم المستخدم بتقديم بيانات صحيحة عند التسجيل.\n3. تحتفظ الإدارة بحق تحديث الخدمات والباقات والمزايا عند الحاجة.\n4. يتم التعامل مع بيانات المستخدمين وفق سياسة الخصوصية المعتمدة.\n5. يحق للإدارة تعليق أي حساب يخالف شروط الاستخدام.",
                'image' => null,
                'sort_order' => 90,
                'is_published' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        // Keep content pages.
    }
};
