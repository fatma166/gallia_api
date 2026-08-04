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

        if (! Schema::hasColumn('site_pages', 'meta')) {
            Schema::table('site_pages', function ($table) {
                $table->json('meta')->nullable()->after('body');
            });
        }

        $now = now();

        DB::table('site_pages')->updateOrInsert(
            ['slug' => 'terms'],
            [
                'path' => '/terms',
                'title' => 'الشروط والأحكام',
                'excerpt' => 'القواعد العامة لاستخدام منصة الجالية الإلكترونية وخدماتها.',
                'body' => "باستخدامك لمنصة الجالية الإلكترونية فإنك توافق على الالتزام بالشروط والأحكام الموضحة في هذه الصفحة.\n\n1. يجب استخدام المنصة للأغراض النظامية والخدمات المجتمعية المعلنة فقط.\n2. يلتزم المستخدم بتقديم بيانات صحيحة عند التسجيل أو طلب الخدمات أو الاشتراك في الفعاليات.\n3. تحتفظ إدارة المنصة بحق مراجعة أو تعليق أي حساب أو طلب يخالف سياسات الاستخدام.\n4. قد يتم تحديث الخدمات أو الرسوم أو الشروط بما يتوافق مع احتياجات الجالية، وسيتم نشر أي تحديثات مهمة عبر المنصة.\n5. استمرار استخدام المنصة بعد نشر التحديثات يعني قبول الشروط المعدلة.",
                'meta' => json_encode([
                    'faq_title' => 'الأسئلة الشائعة',
                    'payment_title' => 'طرق الدفع',
                    'payment_text' => 'يتم توضيح طرق الدفع المتاحة داخل كل خدمة أو باقة عضوية عند الطلب.',
                ], JSON_UNESCAPED_UNICODE),
                'is_published' => true,
                'sort_order' => 90,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        DB::table('site_pages')->updateOrInsert(
            ['slug' => 'privacy'],
            [
                'path' => '/privacy',
                'title' => 'سياسة الخصوصية',
                'excerpt' => 'تعرف على كيفية تعامل منصة الجالية الإلكترونية مع بياناتك وحماية خصوصيتك.',
                'body' => "تحترم منصة الجالية الإلكترونية خصوصية المستخدمين وتلتزم بحماية بياناتهم الشخصية.\n\n1. نجمع البيانات التي يقدمها المستخدم عند التسجيل أو طلب الخدمات أو التواصل معنا.\n2. تُستخدم البيانات لتحسين تجربة المستخدم، وتقديم الخدمات، والرد على الاستفسارات.\n3. لا تتم مشاركة البيانات الشخصية مع أطراف خارجية إلا عند الحاجة القانونية أو بموافقة المستخدم.\n4. نطبق إجراءات مناسبة لحماية البيانات من الوصول غير المصرح به أو التعديل أو الفقدان.\n5. يمكن للمستخدم طلب تحديث بياناته أو الاستفسار عن استخدامها من خلال صفحة تواصل معنا.",
                'meta' => json_encode([
                    'data_owner' => 'منصة الجالية الإلكترونية',
                    'contact_email' => 'info@ecommunity.org',
                ], JSON_UNESCAPED_UNICODE),
                'is_published' => true,
                'sort_order' => 91,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        if (Schema::hasTable('site_pages')) {
            DB::table('site_pages')->whereIn('slug', ['terms', 'privacy'])->delete();
            if (Schema::hasColumn('site_pages', 'meta')) {
                Schema::table('site_pages', function ($table) {
                    $table->dropColumn('meta');
                });
            }
        }
    }
};

