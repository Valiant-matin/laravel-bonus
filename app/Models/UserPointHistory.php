<?php

namespace App\Models;

use App\Models\User;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserPointHistory extends Model
{
    use HasFactory, AsSource, Filterable;

    protected $fillable = [
        'user_id',
        'points',
        'type',
        'name_source',
        'source_id',
        'source_type',
        'product_id',
    ];

    protected $allowedSorts = [
        'user_id',
        'type',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
