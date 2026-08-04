<?php

namespace App\Http\Controllers\Admin;

use App\Models\KnowledgeItem;

class KnowledgeItemsController extends ContentController
{
    protected $model = KnowledgeItem::class;
    protected $title = 'مركز المعرفة';
}
