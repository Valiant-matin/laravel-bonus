<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Screen\AsSource;

class Product extends Model
{
    use HasFactory, AsSource, Filterable;

    protected $fillable = [
        'name',
        'description',
        'price',
        'date',
        'categoryId',
        'photos',
        'is_hidden'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'date' => 'date',
        'photos' => 'array',
    ];

    protected $allowedSorts = [
        'id',
        'name',
        'price',
        'date',
        'categoryId',
    ];

    protected $allowedFilters = [
        'name' => Like::class,
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categoryId');
    }

    public function getFirstImageUrlAttribute()
    {
        if (is_array($this->photos) && isset($this->photos[0]['url'])) {
            return $this->photos[0]['url'];
        }
        return null;
    }

    public function getImageUrlsAttribute()
    {
        if (is_array($this->photos)) {
            return collect($this->photos)->pluck('url')->toArray();
        }
        return [];
    }

    public function scopeActive($query)
    {
        // Удаляем scopeActive, так как поля is_active нет в миграции
        return $query;
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    }
}