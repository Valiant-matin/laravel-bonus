<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;

class Order extends Model
{
    use HasFactory, AsSource, Filterable;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'price',
        'status',
    ];

    public const STATUSES = [
        'pending' => 'В обработке',
        'sent' => 'Отправлен',
        'received' => 'Получен',
    ];

    public static function statusOptions(): array
    {
        return self::STATUSES;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
} 