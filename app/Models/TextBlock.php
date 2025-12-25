<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class TextBlock extends Model
{
    use AsSource, Filterable;

    protected $table = 'text_blocks';

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    protected $allowedFilters = [
        'id',
        'name',
        'code',
    ];

    protected $allowedSorts = [
        'id',
        'name',
        'code',
        'created_at',
        'updated_at',
    ];
}
