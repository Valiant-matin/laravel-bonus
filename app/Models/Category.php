<?php

namespace App\Models;

use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory, AsSource, Filterable;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
    ];

    protected $allowedSorts = [
        'id',
        'name',
    ];

    protected $allowedFilters = [
        'name' => Like::class,
    ];
}
