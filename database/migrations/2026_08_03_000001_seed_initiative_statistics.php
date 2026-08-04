<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('home_statistics')) {
            return;
        }

        $items = [
            ['icon' => 'initiative-years', 'value' => '+8', 'label' => 'سنوات من العطاء', 'sort_order' => 210],
            ['icon' => 'initiative-beneficiaries', 'value' => '+12,850', 'label' => 'مستفيد من المبادرات', 'sort_order' => 211],
            ['icon' => 'initiative-active', 'value' => '18', 'label' => 'مبادرة جارية', 'sort_order' => 212],
            ['icon' => 'initiative-partners', 'value' => '+35', 'label' => 'جهة مشاركة', 'sort_order' => 213],
        ];

        foreach ($items as $item) {
            DB::table('home_statistics')->updateOrInsert(
                ['icon' => $item['icon']],
                array_merge($item, ['is_published' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }
    }

    public function down(): void
    {
        // Keep statistics records.
    }
};
