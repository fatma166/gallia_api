<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        foreach (['services', 'events', 'initiatives'] as $table) {
            if (Schema::hasTable($table) && ! Schema::hasColumn($table, 'is_published')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->boolean('is_published')->default(true)->index();
                });
            }
        }
    }

    public function down() {}
};
