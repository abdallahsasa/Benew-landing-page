<?php

namespace App\Models;

use App\Support\HomepagePhoto;
use Illuminate\Database\Eloquent\Model;

class ClinicalCase extends Model
{
    protected $fillable = ['title', 'display_order', 'published', 'before', 'after'];

    protected $casts = [
        'published' => 'boolean',
        'display_order' => 'integer',
        'before' => 'array',
        'after' => 'array',
    ];

    public function editorData(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'display_order' => $this->display_order,
            'published' => $this->published,
            'before' => HomepagePhoto::present($this->before),
            'after' => HomepagePhoto::present($this->after),
        ];
    }
}
