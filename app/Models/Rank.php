<?php

namespace App\Models;

use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rank extends Model
{
    use HasFactory, AsSource, Filterable;

    public $timestamps = true;

    protected $fillable = [
        'name',
        'points',
        'color',
    ];

    protected $allowedSorts = [
        'id',
        'name',
        'points',
        'color',
        'created_at',
        'updated_at',
    ];

    protected $allowedFilters = [
        'name' => Like::class,
        'points' => Like::class,
        'color' => Like::class,
    ];
}
