<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;

class ServicesController extends ContentController
{
    protected $model = Service::class;
    protected $title = 'الخدمات';
}
