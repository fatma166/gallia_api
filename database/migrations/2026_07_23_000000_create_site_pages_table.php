<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (! Schema::hasTable('site_pages')) {
            Schema::create('site_pages', function (Blueprint $table) {
                $table->id();
                $table->string('path')->unique();
                $table->string('slug')->unique();
                $table->string('title');
                $table->text('excerpt')->nullable();
                $table->longText('body')->nullable();
                $table->string('image', 500)->nullable();
                $table->json('images')->nullable();
                $table->json('links')->nullable();
                $table->json('metadata')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true)->index();
                $table->timestamps();
            });
        }
    }

    public function down() {}
};
