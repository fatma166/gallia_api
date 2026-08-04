<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('membership_plans')) {
            return;
        }

        Schema::table('membership_plans', function (Blueprint $table) {
            if (! Schema::hasColumn('membership_plans', 'name')) $table->string('name')->nullable()->after('id');
            if (! Schema::hasColumn('membership_plans', 'slug')) $table->string('slug')->nullable()->unique()->after('name');
            if (! Schema::hasColumn('membership_plans', 'period')) $table->string('period')->nullable()->after('price');
            if (! Schema::hasColumn('membership_plans', 'tone')) $table->string('tone')->default('light')->after('period');
            if (! Schema::hasColumn('membership_plans', 'badge')) $table->string('badge')->nullable()->after('is_featured');
            if (! Schema::hasColumn('membership_plans', 'features')) $table->json('features')->nullable()->after('badge');
            if (! Schema::hasColumn('membership_plans', 'button_text')) $table->string('button_text')->default('اختر هذه الباقة')->after('features');
            if (! Schema::hasColumn('membership_plans', 'button_url')) $table->string('button_url')->nullable()->after('button_text');
        });

        foreach (DB::table('membership_plans')->get() as $plan) {
            $name = $plan->name ?: ($plan->name_ar ?? 'باقة عضوية');
            $slug = $plan->slug ?: ($plan->code ?? Str::slug($name));
            DB::table('membership_plans')->where('id', $plan->id)->update([
                'name' => $name,
                'slug' => $slug,
                'period' => $plan->period ?: ((int)($plan->duration_months ?? 12) . ' شهر'),
                'tone' => $plan->tone ?: (($plan->is_featured ?? false) ? 'blue' : 'light'),
                'badge' => $plan->badge ?: (($plan->is_featured ?? false) ? 'الأكثر اختياراً' : null),
                'features' => $plan->features ?: json_encode(array_filter([$plan->description_ar ?? null]), JSON_UNESCAPED_UNICODE),
                'button_text' => $plan->button_text ?: 'اختر هذه الباقة',
                'button_url' => $plan->button_url ?: '/register',
            ]);
        }
    }

    public function down(): void
    {
        // Keep columns to avoid data loss.
    }
};
