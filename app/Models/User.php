<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Filters\Types\WhereDateStartEnd;
use Orchid\Platform\Models\User as Authenticatable;

class User extends Authenticatable
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'telegram_chat_id',
        'avatar',
        'external_id',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'permissions',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'permissions'       => 'array',
        'email_verified_at' => 'datetime',
        'telegram_chat_id'  => 'integer',
        'external_id'       => 'integer',
        'deleted_at'        => 'datetime',
    ];

    /**
     * The attributes for which you can use filters in url.
     *
     * @var array
     */
    protected $allowedFilters = [
        'id'              => Where::class,
        'name'            => Like::class,
        'email'           => Like::class,
        'telegram_chat_id' => Where::class,
        'external_id'      => Where::class,
        'updated_at'       => WhereDateStartEnd::class,
        'created_at'       => WhereDateStartEnd::class,
        'deleted_at'       => WhereDateStartEnd::class,
    ];

    /**
     * The attributes for which can use sort in url.
     *
     * @var array
     */
    protected $allowedSorts = [
        'id',
        'name',
        'email',
        'telegram_chat_id',
        'external_id',
        'updated_at',
        'created_at',
        'deleted_at',
    ];

    public function userPoints()
    {
        return $this->hasOne(UserPoint::class);
    }
}