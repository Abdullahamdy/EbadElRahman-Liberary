<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'featured' => 'boolean',
        'status' => 'boolean',
        'attributes_json' => 'array',
    ];

    public const PRODUCT_TYPES = [
        'book' => 'كتاب / ملخص دراسي',
        'bukhoor' => 'بخور وعطور',
        'stationery' => 'أدوات مدرسية ومكتبية',
        'gift' => 'هدايا وإكسسوارات',
        'general' => 'منتج عام',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'display_name',
            ],
        ];
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: ($this->product_name ?: 'منتج-' . ($this->id ?? uniqid()));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function productTypeLabel(): string
    {
        return self::PRODUCT_TYPES[$this->product_type] ?? $this->product_type;
    }

    public function statusLabel(): string
    {
        return $this->status ? 'نشط' : 'غير نشط';
    }
}
