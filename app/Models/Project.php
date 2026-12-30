<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title',
        'client',
        'industry',
        'kind',
        'category',
        'year',
        'image',
        'alt',
        'extra',
        'extra_alt',
        'live_url',
        'live_status',
        'related_services',
        'role',
        'stack',
        'intro',
        'challenge',
        'approach',
        'features',
        'results',
        'highlight',
        'is_published',
        'is_featured',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'related_services' => 'array',
            'role' => 'array',
            'stack' => 'array',
            'features' => 'array',
            'results' => 'array',
            'highlight' => 'array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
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
            'title' => $this->title,
            'client' => $this->client,
            'industry' => $this->industry,
            'kind' => $this->kind,
            'category' => $this->category,
            'year' => (int) $this->year,
            'image' => $this->image,
            'alt' => $this->alt ?: "{$this->title} case study built by Duno in Kashmir",
            'extra' => $this->extra ?: $this->image,
            'extra_alt' => $this->extra_alt ?: ($this->alt ?: "{$this->title} interface showcase"),
            'live_url' => $this->live_url,
            'live_status' => $this->live_status ?: 'Verified Duno showcase',
            'related_services' => $this->related_services ?? [],
            'role' => $this->role ?? [],
            'stack' => $this->stack ?? [],
            'intro' => $this->intro,
            'challenge' => $this->challenge,
            'approach' => $this->approach,
            'features' => $this->features ?? [],
            'results' => $this->results ?? [],
            'highlight' => $this->highlight ?? [
                'text' => $this->intro,
                'who' => "Architecture Note · {$this->title}",
            ],
        ];
    }
}
