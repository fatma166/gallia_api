<?php

namespace Database\Seeders;

use App\Models\{Event, HomeStatistic, News, Service, SitePage, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->seedUsers();
        $this->seedSettings();
        $this->seedHomeStatistics();
        $this->seedServices();
        $this->seedNews();
        $this->seedEvents();
        $this->seedFrontendPages();
    }

    private function seedUsers()
    {
        foreach ([
            'admin' => 'مدير النظام',
            'editor' => 'محرر المحتوى',
            'employee' => 'موظف',
            'member' => 'عضو',
        ] as $role => $name) {
            $password = Hash::make('password');
            $data = ['name' => $name, 'role' => $role, 'password' => $password];

            foreach (['full_name' => $name, 'uuid' => (string) Str::uuid(), 'status' => 'active', 'password_hash' => $password] as $column => $value) {
                if (Schema::hasColumn('users', $column)) {
                    $data[$column] = $value;
                }
            }

            User::updateOrCreate(['email' => $role.'@community.test'], $data);
        }
    }

    private function seedSettings()
    {
        foreach ([
            'site_name' => 'الجالية الإلكترونية',
            'site_description' => 'منصة رقمية شاملة لخدمة أبناء الجالية السودانية في جميع أنحاء العالم',
            'contact_email' => 'info@ecommunity.org',
            'contact_phone' => '0566272719',
            'logo' => '/community-logo.png',
            'hero_image' => '/hero-art.png',
            'map_image' => '/world-map.png',
            'footer_mark' => '/community-mark.png',
            'hero_eyebrow' => 'مرحباً بكم في منصة',
            'hero_title' => 'الجالية الإلكترونية',
            'hero_subtitle' => 'معاً .. نصنع المستقبل',
            'hero_description' => 'منصة رقمية شاملة لخدمة أبناء الجالية السودانية في جميع أنحاء العالم',
            'services_title' => 'خدماتنا',
            'services_description' => 'مجموعة متكاملة من الخدمات الرقمية لخدمة أبناء الجالية',
            'news_title' => 'آخر الأخبار',
            'events_title' => 'الفعاليات القادمة',
            'statistics_title' => 'أرقامنا تتحدث',
            'statistics_description' => 'نلتزم بخدمتكم وتطوير خدماتنا',
            'about_title' => 'عن الجالية الإلكترونية',
            'about_body' => 'نحن منصة رقمية رائدة تهدف إلى خدمة الجالية السودانية وربط أبنائها حول العالم، وتقديم خدمات مبتكرة تسهم في تعزيز التواصل ودعم التنمية المستدامة لوطننا.',
            'working_hours' => 'الأحد - الخميس: 9 ص - 5 مساءً',
            'location' => 'المملكة العربية السعودية',
        ] as $key => $value) {
            DB::table('site_settings')->updateOrInsert(
                ['setting_key' => $key],
                ['setting_value' => json_encode($value, JSON_UNESCAPED_UNICODE), 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    private function seedHomeStatistics()
    {
        foreach ([
            ['value' => '850K+', 'label' => 'أبناء الجالية', 'icon' => 'users'],
            ['value' => '45+', 'label' => 'دولة حول العالم', 'icon' => 'globe'],
            ['value' => '120+', 'label' => 'الخدمات المقدمة', 'icon' => 'file-text'],
            ['value' => '35K+', 'label' => 'المستفيدون من الخدمات', 'icon' => 'user'],
            ['value' => '200+', 'label' => 'المبادرات والبرامج', 'icon' => 'heart'],
        ] as $index => $item) {
            HomeStatistic::updateOrCreate(
                ['label' => $item['label']],
                $item + ['sort_order' => $index + 1, 'is_published' => true]
            );
        }
    }

    private function seedServices()
    {
        $this->seedServiceCategories();

        foreach ([
            ['title' => 'العضوية', 'slug' => 'membership', 'excerpt' => 'انضم مجاناً وكن جزءاً من عائلة الجالية', 'link' => '/membership'],
            ['title' => 'الاجتماعية', 'slug' => 'social', 'excerpt' => 'مبادرات اجتماعية ودعم للمحتاجين والمرضى', 'link' => '/social'],
            ['title' => 'التعليم', 'slug' => 'education', 'excerpt' => 'برامج تعليمية وتدريبية لتطوير المهارات', 'link' => '/education'],
            ['title' => 'الثقافية', 'slug' => 'cultural', 'excerpt' => 'فعاليات ثقافية وتراثية وفنية متنوعة', 'link' => '/cultural'],
            ['title' => 'الرياضة', 'slug' => 'sports', 'excerpt' => 'الأنشطة والبطولات الرياضية', 'link' => '/sports'],
            ['title' => 'الاستشارات القانونية', 'slug' => 'legal-consultations', 'excerpt' => 'استشارات قانونية موثوقة لأبناء الجالية', 'link' => '/legal-consultations'],
            ['title' => 'الفرص والمبادرات', 'slug' => 'opportunities', 'excerpt' => 'فرص عمل واستثمار ومشاريع تنموية', 'link' => '/opportunities'],
            ['title' => 'السوق السوداني', 'slug' => 'sudanese-market', 'excerpt' => 'منتجات وخدمات سودانية تحت سقف واحد', 'link' => '/market'],
        ] as $service) {
            $categoryId = Schema::hasTable('service_categories')
                ? DB::table('service_categories')->where('slug', $service['slug'])->value('id')
                : null;

            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service + ['category_id' => $categoryId ?: 1, 'is_published' => true, 'published_at' => now()]
            );
        }
    }

    private function seedServiceCategories()
    {
        if (! Schema::hasTable('service_categories')) {
            return;
        }

        foreach ([
            ['slug' => 'membership', 'name_ar' => 'العضوية', 'description_ar' => 'انضم مجاناً وكن جزءاً من عائلة الجالية', 'route' => '/membership'],
            ['slug' => 'social', 'name_ar' => 'الاجتماعية', 'description_ar' => 'مبادرات اجتماعية ودعم للمحتاجين والمرضى', 'route' => '/social'],
            ['slug' => 'education', 'name_ar' => 'التعليم', 'description_ar' => 'برامج تعليمية وتدريبية لتطوير المهارات', 'route' => '/education'],
            ['slug' => 'cultural', 'name_ar' => 'الثقافية', 'description_ar' => 'فعاليات ثقافية وتراثية وفنية متنوعة', 'route' => '/cultural'],
            ['slug' => 'sports', 'name_ar' => 'الرياضة', 'description_ar' => 'الأنشطة والبطولات الرياضية', 'route' => '/sports'],
            ['slug' => 'legal-consultations', 'name_ar' => 'الاستشارات القانونية', 'description_ar' => 'استشارات قانونية موثوقة لأبناء الجالية', 'route' => '/legal-consultations'],
            ['slug' => 'opportunities', 'name_ar' => 'الفرص والمبادرات', 'description_ar' => 'فرص عمل واستثمار ومشاريع تنموية', 'route' => '/opportunities'],
            ['slug' => 'sudanese-market', 'name_ar' => 'السوق السوداني', 'description_ar' => 'منتجات وخدمات سودانية تحت سقف واحد', 'route' => '/market'],
        ] as $index => $category) {
            DB::table('service_categories')->updateOrInsert(
                ['slug' => $category['slug']],
                $category + ['is_active' => true, 'sort_order' => $index + 1]
            );
        }
    }

    private function seedNews()
    {
        foreach ([
            ['title' => 'إطلاق منصة التعليم الإلكتروني للجالية', 'date' => '2025-06-03', 'image' => '/community-mark.png'],
            ['title' => 'نجاح مبادرة دعم المدارس في السودان', 'date' => '2025-06-02', 'image' => '/world-map.png'],
            ['title' => 'تخريج دفعة جديدة من أبناء الجالية', 'date' => '2025-06-01', 'image' => '/hero-art.png'],
        ] as $index => $item) {
            News::updateOrCreate(
                ['slug' => 'home-news-'.($index + 1)],
                [
                    'title' => $item['title'],
                    'excerpt' => 'ملخص مختصر للخبر يعرض أهم التفاصيل والمستجدات المرتبطة بالجالية السودانية وخدماتها.',
                    'body' => $item['title'],
                    'image' => $item['image'],
                    'is_published' => true,
                    'published_at' => $item['date'].' 09:00:00',
                ]
            );
        }
    }

    private function seedEvents()
    {
        foreach ([
            ['title' => 'يوم رياضي عائلي مفتوح', 'date' => '2025-06-15', 'image' => '/hero-art.png'],
            ['title' => 'سباق الجري السنوي للجالية', 'date' => '2025-06-08', 'image' => '/world-map.png'],
            ['title' => 'بطولة كرة السلة للجالية', 'date' => '2025-06-01', 'image' => '/community-mark.png'],
        ] as $index => $item) {
            Event::updateOrCreate(
                ['slug' => 'home-event-'.($index + 1)],
                [
                    'title' => $item['title'],
                    'excerpt' => $item['title'],
                    'body' => 'تفاصيل الفعالية ومعلومات التسجيل والموقع.',
                    'image' => $item['image'],
                    'event_date' => $item['date'],
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }
    }

    private function seedFrontendPages()
    {
        $pages = $this->extractFrontendPages('http://localhost:3000') ?: $this->fallbackPages();

        foreach ($pages as $index => $page) {
            SitePage::updateOrCreate(
                ['path' => $page['path']],
                [
                    'slug' => $page['slug'],
                    'title' => $page['title'] ?: 'الجالية الإلكترونية',
                    'excerpt' => mb_substr($page['body'], 0, 250),
                    'body' => $page['body'],
                    'image' => $page['images'][0]['src'] ?? '/community-mark.png',
                    'images' => $page['images'],
                    'links' => $page['links'],
                    'metadata' => ['source' => 'frontend', 'seeded_from' => $page['path']],
                    'sort_order' => $index + 1,
                    'is_published' => true,
                ]
            );
        }
    }

    private function extractFrontendPages(string $baseUrl): array
    {
        $queue = ['/'];
        $seen = [];
        $pages = [];

        for ($i = 0; $i < count($queue); $i++) {
            $path = $queue[$i];
            if (isset($seen[$path])) {
                continue;
            }

            $seen[$path] = true;
            $html = $this->fetchFrontendHtml($baseUrl.$path);
            if (! $html) {
                continue;
            }

            $links = $this->extractFrontendLinks($html);
            foreach ($links as $link) {
                if (! isset($seen[$link]) && ! in_array($link, $queue, true)) {
                    $queue[] = $link;
                }
            }

            $pages[] = [
                'path' => $path,
                'slug' => $path === '/' ? 'home' : str_replace('/', '-', trim($path, '/')),
                'title' => $this->extractHtmlTitle($html),
                'body' => mb_substr($this->htmlToText($html), 0, 20000),
                'images' => $this->extractFrontendImages($html),
                'links' => $links,
            ];
        }

        return $pages;
    }

    private function fetchFrontendHtml(string $url): ?string
    {
        $context = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);
        $html = @file_get_contents($url, false, $context);

        return is_string($html) && str_contains($html, '<html') ? $html : null;
    }

    private function extractFrontendLinks(string $html): array
    {
        preg_match_all('/href="([^"]+)"/', $html, $matches);

        return collect($matches[1] ?? [])
            ->filter(fn ($href) => str_starts_with($href, '/') && ! str_starts_with($href, '/_next'))
            ->map(fn ($href) => explode('#', $href)[0])
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function extractFrontendImages(string $html): array
    {
        preg_match_all('/<img\b[^>]*>/i', $html, $matches);

        return collect($matches[0] ?? [])->map(function ($tag) {
            preg_match('/\bsrc="([^"]+)"/', $tag, $src);
            preg_match('/\balt="([^"]*)"/', $tag, $alt);

            return ['src' => $src[1] ?? '', 'alt' => $alt[1] ?? ''];
        })->filter(fn ($image) => $image['src'])->values()->all();
    }

    private function extractHtmlTitle(string $html): string
    {
        preg_match('/<h1[^>]*>(.*?)<\/h1>/s', $html, $heading);
        if (! empty($heading[1])) {
            return trim($this->htmlToText($heading[1]));
        }

        preg_match('/<title>(.*?)<\/title>/s', $html, $matches);

        return trim($matches[1] ?? 'الجالية الإلكترونية');
    }

    private function htmlToText(string $html): string
    {
        $html = preg_replace('/<script[\s\S]*?<\/script>/i', ' ', $html);
        $html = preg_replace('/<style[\s\S]*?<\/style>/i', ' ', $html);
        $html = preg_replace('/<svg[\s\S]*?<\/svg>/i', ' ', $html);
        $html = preg_replace('/<[^>]+>/', ' ', $html);
        $text = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private function fallbackPages(): array
    {
        return [
            ['path' => '/', 'slug' => 'home', 'title' => 'الجالية الإلكترونية', 'body' => 'منصة رقمية شاملة لخدمة أبناء الجالية السودانية في جميع أنحاء العالم.', 'images' => [['src' => '/community-logo.png', 'alt' => 'الجالية الإلكترونية']], 'links' => ['/about', '/services', '/news', '/events']],
            ['path' => '/about', 'slug' => 'about', 'title' => 'عن الجالية', 'body' => 'منصة رقمية شاملة تخدم أبناء الجالية السودانية في جميع أنحاء العالم.', 'images' => [['src' => '/community-mark.png', 'alt' => 'الجالية الإلكترونية']], 'links' => ['/']],
            ['path' => '/news', 'slug' => 'news', 'title' => 'الأخبار والمقالات', 'body' => 'اكتشف آخر الأخبار والمستجدات.', 'images' => [['src' => '/community-logo.png', 'alt' => 'الأخبار']], 'links' => ['/']],
            ['path' => '/events', 'slug' => 'events', 'title' => 'الفعاليات', 'body' => 'اكتشف الفعاليات القادمة وشارك فيها.', 'images' => [['src' => '/community-logo.png', 'alt' => 'الفعاليات']], 'links' => ['/']],
        ];
    }
}
