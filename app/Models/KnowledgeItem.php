<?php

namespace App\Models;

class KnowledgeItem extends ContentItem
{
    protected $table = 'knowledge_items';
    protected $casts = ['is_published' => 'boolean', 'metadata' => 'array', 'published_at' => 'datetime', 'event_date' => 'date'];
}
