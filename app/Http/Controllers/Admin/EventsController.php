<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;

class EventsController extends ContentController
{
    protected $model = Event::class;
    protected $title = 'الفعاليات';
}
