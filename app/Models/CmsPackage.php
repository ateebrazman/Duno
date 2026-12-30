<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsPackage extends Model
{
    protected $table = 'cms_packages';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'category_id',
        'category_label',
        'category_short_label',
        'category_description',
        'tier',
        'name',
        'desc',
        'price_std',
        'price_mng',
        'period_std',
        'period_mng',
        'delivery',
        'scope',
        'budget_match',
        'needs',
        'featured',
        'cta',
        'features',
        'is_published',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'needs' => 'array',
            'features' => 'array',
            'featured' => 'boolean',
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
            'id' => $this->slug,
            'tier' => $this->tier,
            'name' => $this->name,
            'desc' => $this->desc,
            'price_std' => $this->price_std,
            'price_mng' => $this->price_mng,
            'period_std' => $this->period_std,
            'period_mng' => $this->period_mng,
            'delivery' => $this->delivery,
            'scope' => $this->scope,
            'budget_match' => $this->budget_match,
            'needs' => $this->needs ?? [],
            'featured' => (bool) $this->featured,
            'cta' => $this->cta,
            'features' => $this->features ?? [],
        ];
    }
}
