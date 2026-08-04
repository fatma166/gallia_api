<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Service, News, Event, Initiative, Partner, SitePage, HomeStatistic};
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    { 
        $settings = DB::table('site_settings')->pluck('setting_value', 'setting_key')
            ->map(fn ($value) => json_decode($value, true) ?? $value);
//print_r(Service::where('is_published', true)->orderByDesc('id')->take(8)->get());exit;
        return response()->json([
            'settings' => $settings,
            'hero' => [
                'eyebrow' => $settings['hero_eyebrow'] ?? 'مرحباً بكم في منصة',
                'title' => $settings['hero_title'] ?? 'الجالية الإلكترونية',
                'subtitle' => $settings['hero_subtitle'] ?? 'معاً .. نصنع المستقبل',
                'description' => $settings['hero_description'] ?? 'منصة رقمية شاملة لخدمة أبناء الجالية السودانية في جميع أنحاء العالم',
                'image' => $settings['hero_image'] ?? '/hero-art.png',
            ],
            'sections' => [
                'services_title' => $settings['services_title'] ?? 'خدماتنا',
                'services_description' => $settings['services_description'] ?? 'مجموعة متكاملة من الخدمات الرقمية لخدمة أبناء الجالية',
                'news_title' => $settings['news_title'] ?? 'آخر الأخبار',
                'events_title' => $settings['events_title'] ?? 'الفعاليات القادمة',
                'about_title' => $settings['about_title'] ?? 'عن الجالية الإلكترونية',
                'about_body' => $settings['about_body'] ?? 'نحن منصة رقمية رائدة تهدف إلى خدمة الجالية السودانية وربط أبنائها حول العالم، وتقديم خدمات مبتكرة تسهم في تعزيز التواصل ودعم التنمية المستدامة لوطننا.',
            ],
            'services' => Service::where('is_published', true)->orderByDesc('id')->take(8)->get(),
            'statistics' => HomeStatistic::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'news' => News::where('is_published', true)->orderByDesc('id')->take(3)->get(),
            'latest_news' => News::where('is_published', true)->orderByDesc('id')->take(3)->get(),
            'events' => Event::where('is_published', true)->orderByDesc('id')->take(3)->get(),
            'upcoming_events' => Event::where('is_published', true)->orderByDesc('id')->take(3)->get(),
            'initiatives' => Initiative::where('is_published', true)->orderByDesc('id')->take(3)->get(),
            'partners' => Partner::where('is_published', true)->orderByDesc('id')->take(12)->get(),
            'pages' => SitePage::where('is_published', true)->orderBy('sort_order')->get(['id', 'path', 'slug', 'title', 'excerpt', 'image']),
        ]);
    }
}
