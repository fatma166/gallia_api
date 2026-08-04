<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteSettingsController extends Controller
{
    public function edit()
    {
        $settings = DB::table('site_settings')->pluck('setting_value', 'setting_key')
            ->map(fn ($value) => json_decode($value, true) ?? $value);

        return view('admin.settings.edit', ['settings' => $settings]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:150',
            'site_description' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:30',
            'contact_title' => 'nullable|string|max:150',
            'contact_subtitle' => 'nullable|string|max:190',
            'contact_description' => 'nullable|string',
            'contact_whatsapp' => 'nullable|string|max:50',
            'contact_address' => 'nullable|string|max:255',
            'contact_working_hours' => 'nullable|string|max:190',
            'contact_map_url' => 'nullable|string|max:500',
            'contact_map_embed_url' => 'nullable|string|max:1000',
            'contact_response_time' => 'nullable|string|max:190',
            'contact_support_note' => 'nullable|string|max:255',
            'social_facebook' => 'nullable|string|max:500',
            'social_x' => 'nullable|string|max:500',
            'social_youtube' => 'nullable|string|max:500',
            'social_instagram' => 'nullable|string|max:500',
            'social_linkedin' => 'nullable|string|max:500',
            'hero_eyebrow' => 'nullable|string|max:150',
            'hero_title' => 'nullable|string|max:150',
            'hero_subtitle' => 'nullable|string|max:150',
            'hero_description' => 'nullable|string',
            'services_title' => 'nullable|string|max:150',
            'services_description' => 'nullable|string',
            'news_title' => 'nullable|string|max:150',
            'events_title' => 'nullable|string|max:150',
            'about_title' => 'nullable|string|max:150',
            'about_body' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'hero_image' => 'nullable|image|max:4096',
        ]);

        foreach ([
            'site_name', 'site_description', 'contact_email', 'contact_phone',
            'contact_title', 'contact_subtitle', 'contact_description', 'contact_whatsapp', 'contact_address', 'contact_working_hours', 'contact_map_url', 'contact_map_embed_url', 'contact_response_time', 'contact_support_note',
            'social_facebook', 'social_x', 'social_youtube', 'social_instagram', 'social_linkedin',
            'hero_eyebrow', 'hero_title', 'hero_subtitle', 'hero_description',
            'services_title', 'services_description', 'news_title', 'events_title',
            'about_title', 'about_body',
        ] as $key) {
            if ($request->has($key)) {
                DB::table('site_settings')->updateOrInsert(
                    ['setting_key' => $key],
                    ['setting_value' => json_encode($request->input($key), JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
                );
            }
        }

        foreach (['logo', 'hero_image'] as $key) {
            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('site', 'public');
                DB::table('site_settings')->updateOrInsert(
                    ['setting_key' => $key],
                    ['setting_value' => json_encode('/storage/'.$path, JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
                );
            }
        }

        return back()->with('ok', 'تم حفظ إعدادات الموقع والصور بنجاح');
    }
}
