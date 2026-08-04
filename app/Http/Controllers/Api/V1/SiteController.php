<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    public function settings()
    {
        return DB::table('site_settings')->pluck('setting_value', 'setting_key')
            ->map(fn ($value) => json_decode($value, true) ?? $value);
    }

    public function serviceCategories()
    {
        return DB::table('service_categories')->where('is_active', 1)->orderBy('sort_order')->get();
    }

    public function serviceCategoryDetails($slug)
    {
        $category = DB::table('service_categories')->where('slug', $slug)->where('is_active', 1)->first();
        abort_unless($category, 404);

        return response()->json([
            'category' => $category,
            'services' => DB::table('services')->where('category_id', $category->id)->where('is_active', 1)->orderBy('sort_order')->get(),
            'statistics' => DB::table('statistics')->where('scope', 'category')->where('category_id', $category->id)->get(),
            'news' => DB::getSchemaBuilder()->hasTable('news_items')
                ? DB::table('news_items')->where('category_id', $category->id)->orderByDesc('id')->limit(5)->get()
                : collect(),
            'initiatives' => DB::table('initiatives')->where('category_id', $category->id)->orderByDesc('id')->limit(5)->get(),
        ]);
    }

    public function membershipPlans()
    {
        return DB::table('membership_plans')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($plan) {
                $features = $plan->features ?? null;
                $decodedFeatures = is_string($features) ? (json_decode($features, true) ?: []) : [];

                return [
                    'id' => $plan->id,
                    'name' => $plan->name ?: ($plan->name_ar ?? 'باقة عضوية'),
                    'slug' => $plan->slug ?: ($plan->code ?? null),
                    'price' => isset($plan->currency) && $plan->currency && is_numeric($plan->price) ? rtrim(rtrim(number_format((float) $plan->price, 2, '.', ''), '0'), '.').' '.$plan->currency : $plan->price,
                    'period' => $plan->period ?: (isset($plan->duration_months) ? $plan->duration_months.' شهر' : null),
                    'tone' => $plan->tone ?: ((bool) ($plan->is_featured ?? false) ? 'blue' : 'light'),
                    'is_featured' => (bool) ($plan->is_featured ?? false),
                    'badge' => $plan->badge ?: ((bool) ($plan->is_featured ?? false) ? 'الأكثر اختياراً' : null),
                    'features' => $decodedFeatures ?: array_values(array_filter([$plan->description_ar ?? null])),
                    'button_text' => $plan->button_text ?: 'اختر هذه الباقة',
                    'button_url' => $plan->button_url ?: '/register',
                    'sort_order' => $plan->sort_order ?? 0,
                ];
            });
    }

    public function statistics()
    {
        return DB::table('statistics')->where('scope', 'site')->get();
    }

    public function library(Request $request)
    {
        return DB::table('library_items')
            ->where('is_public', 1)
            ->when($request->category_id, fn ($query, $id) => $query->where('category_id', $id))
            ->orderByDesc('id')
            ->paginate((int) $request->input('per_page', 12));
    }

    public function organizations()
    {
        return DB::table('partner_organizations')->where('is_active', 1)->orderBy('sort_order')->get();
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:190', 'category_id' => 'nullable|integer']);

        if (DB::getSchemaBuilder()->hasTable('newsletter_subscriptions')) {
            DB::table('newsletter_subscriptions')->updateOrInsert(
                ['email' => $data['email']],
                ['category_id' => $data['category_id'] ?? null, 'status' => 'subscribed', 'subscribed_at' => now(), 'unsubscribed_at' => null]
            );
        } else {
            DB::table('subscriptions')->updateOrInsert(
                ['email' => $data['email']],
                ['title' => 'اشتراك النشرة البريدية', 'is_published' => true, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        return response()->json(['message' => 'تم الاشتراك بنجاح'], 201);
    }

    public function contact(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:150', 'email' => 'required|email|max:190', 'phone' => 'nullable|string|max:30', 'subject' => 'required|string|max:255', 'message' => 'required|string']);
        DB::table('contact_messages')->insert($data + ['status' => 'new', 'created_at' => now(), 'updated_at' => now()]);
        return response()->json(['message' => 'وصلتنا رسالتك بنجاح'], 201);
    }

    public function legalConsultation(Request $request)
    {
        $data = $request->validate(['requester_name' => 'required|string|max:150', 'requester_email' => 'required|email|max:190', 'requester_phone' => 'nullable|string|max:30', 'consultation_type' => 'required|string|max:100', 'subject' => 'required|string|max:255', 'details' => 'required|string']);
        DB::table('legal_consultations')->insert($data + ['status' => 'new', 'created_at' => now()]);
        return response()->json(['message' => 'تم إرسال طلب الاستشارة'], 201);
    }
}