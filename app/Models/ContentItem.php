<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class ContentItem extends Model
{
    protected $guarded = [];
    protected $casts = ['is_published' => 'boolean', 'metadata' => 'array', 'published_at' => 'datetime', 'event_date' => 'date'];

    public function getTitleAttribute($value)
    {
        return $value ?: ($this->attributes['title_ar'] ?? null);
    }

    public function getExcerptAttribute($value)
    {
        return $value ?: ($this->attributes['summary_ar'] ?? $this->attributes['description_ar'] ?? null);
    }

    public function getBodyAttribute($value)
    {
        return $value ?: ($this->attributes['details_ar'] ?? $this->attributes['description_ar'] ?? null);
    }

    public function getImageAttribute($value)
    {
        return $value ?: ($this->attributes['image_path'] ?? null);
    }

    public function getEventDateAttribute($value)
    {
        return $value ?: (isset($this->attributes['event_start']) ? substr($this->attributes['event_start'], 0, 10) : null);
    }

    protected static function booted()
    {
        static::saving(function (Model $model) {
            $table = $model->getTable();

            if (Schema::hasColumn($table, 'title_ar') && empty($model->title_ar)) {
                $model->title_ar = $model->title;
            }
            if (Schema::hasColumn($table, 'summary_ar') && empty($model->summary_ar)) {
                $model->summary_ar = $model->excerpt;
            }
            if (Schema::hasColumn($table, 'details_ar') && empty($model->details_ar)) {
                $model->details_ar = $model->body;
            }
            if (Schema::hasColumn($table, 'description_ar') && empty($model->description_ar)) {
                $model->description_ar = $model->body ?: $model->excerpt;
            }
            if (Schema::hasColumn($table, 'image_path') && empty($model->image_path)) {
                $model->image_path = $model->image;
            }
            if (Schema::hasColumn($table, 'event_start') && empty($model->event_start)) {
                $model->event_start = $model->event_date ?: now();
            }
            if (Schema::hasColumn($table, 'status') && empty($model->status)) {
                $model->status = ($model->is_published ?? true) ? 'published' : 'draft';
            }
            if (Schema::hasColumn($table, 'is_active') && $model->is_active === null) {
                $model->is_active = $model->is_published ?? true;
            }
            if ($table === 'services' && Schema::hasColumn('services', 'category_id') && empty($model->category_id)) {
                $model->category_id = DB::table('service_categories')->value('id') ?: 1;
            }
        });
    }
}
