<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsService extends Model
{
    protected $table = 'cms_services';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'service_key',
        'no',
        'slug',
        'title',
        'short',
        'body',
        'image',
        'alt',
        'items',
        'is_published',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toStudioArray(): array
    {
        return [
            'id' => $this->service_key,
            'no' => $this->no,
            'slug' => $this->slug,
            'title' => $this->title,
            'short' => $this->short,
            'body' => $this->body,
            'image' => $this->image,
            'alt' => $this->alt ?: "{$this->title} by Duno in Kashmir",
            'items' => $this->items ?? [],
        ];
    }
}
