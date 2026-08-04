<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;

class NewsCategoriesController extends Controller
{
    public function index()
    {
        return NewsCategory::query()
            ->where('is_active', true)
            ->withCount(['news' => fn ($query) => $query->where('is_published', true)])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
