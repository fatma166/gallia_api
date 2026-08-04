<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('email', 190);
                $table->string('phone', 30)->nullable();
                $table->string('subject', 255);
                $table->longText('message');
                $table->string('status', 40)->default('new');
                $table->timestamps();
            });
        }

        $settings = [
            'contact_title' => 'تواصل معنا',
            'contact_subtitle' => 'نحن هنا لخدمتكم والإجابة على استفساراتكم',
            'contact_description' => 'يمكنك التواصل مع فريق الجالية الإلكترونية عبر النموذج أو من خلال بيانات التواصل الرسمية، وسنرد عليك في أقرب وقت ممكن.',
            'contact_email' => 'info@ecommunity.org',
            'contact_phone' => '0566272719',
            'contact_whatsapp' => '+966566272719',
            'contact_address' => 'جدة، المملكة العربية السعودية',
            'contact_working_hours' => 'الأحد - الخميس: 9 صباحاً - 5 مساءً',
            'contact_map_url' => 'https://maps.google.com/?q=Jeddah%20Saudi%20Arabia',
            'social_facebook' => 'https://facebook.com/ecommunity',
            'social_x' => 'https://x.com/ecommunity',
            'social_youtube' => 'https://youtube.com/@ecommunity',
            'social_instagram' => 'https://instagram.com/ecommunity',
            'social_linkedin' => 'https://linkedin.com/company/ecommunity',
        ];

        foreach ($settings as $key => $value) {
            DB::table('site_settings')->updateOrInsert(
                ['setting_key' => $key],
                ['setting_value' => json_encode($value, JSON_UNESCAPED_UNICODE), 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        // Keep messages and settings.
    }
};
