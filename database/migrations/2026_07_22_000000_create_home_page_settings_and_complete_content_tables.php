<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (! Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('setting_key')->unique();
                $table->longText('setting_value')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('site_settings', function (Blueprint $table) {
                if (! Schema::hasColumn('site_settings', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (! Schema::hasColumn('site_settings', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }

        foreach (['services', 'news', 'events', 'initiatives', 'partners'] as $tableName) {
            if (! Schema::hasTable($tableName)) {
                Schema::create($tableName, function (Blueprint $table) {
                    $table->id();
                    $table->string('title');
                    $table->string('slug')->nullable()->index();
                    $table->text('excerpt')->nullable();
                    $table->longText('body')->nullable();
                    $table->string('image', 500)->nullable();
                    $table->string('link', 500)->nullable();
                    $table->date('event_date')->nullable();
                    $table->timestamp('published_at')->nullable();
                    $table->boolean('is_published')->default(true)->index();
                    $table->json('metadata')->nullable();
                    $table->timestamps();
                });
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (! Schema::hasColumn($tableName, 'title')) {
                    $table->string('title')->nullable();
                }
                if (! Schema::hasColumn($tableName, 'slug')) {
                    $table->string('slug')->nullable()->index();
                }
                if (! Schema::hasColumn($tableName, 'excerpt')) {
                    $table->text('excerpt')->nullable();
                }
                if (! Schema::hasColumn($tableName, 'body')) {
                    $table->longText('body')->nullable();
                }
                if (! Schema::hasColumn($tableName, 'image')) {
                    $table->string('image', 500)->nullable();
                }
                if (! Schema::hasColumn($tableName, 'link')) {
                    $table->string('link', 500)->nullable();
                }
                if (! Schema::hasColumn($tableName, 'event_date')) {
                    $table->date('event_date')->nullable();
                }
                if (! Schema::hasColumn($tableName, 'published_at')) {
                    $table->timestamp('published_at')->nullable();
                }
                if (! Schema::hasColumn($tableName, 'is_published')) {
                    $table->boolean('is_published')->default(true)->index();
                }
                if (! Schema::hasColumn($tableName, 'metadata')) {
                    $table->json('metadata')->nullable();
                }
            });
        }
    }

    public function down() {}
};
