<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalPost extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'tag',
        'date',
        'updated_at_display',
        'read',
        'author_slug',
        'author_name',
        'image',
        'alt',
        'related_service',
        'title',
        'excerpt',
        'body',
        'is_published',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read' => 'integer',
            'body' => 'array',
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
            'slug' => $this->slug,
            'tag' => $this->tag,
            'date' => $this->date,
            'updated_at' => $this->updated_at_display ?: $this->date,
            'read' => (int) $this->read,
            'author_slug' => $this->author_slug,
            'author_name' => $this->author_name,
            'image' => $this->image,
            'alt' => $this->alt ?: $this->title,
            'related_service' => $this->related_service ?: 'website-development',
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'body' => $this->body ?? [],
        ];
    }
}
