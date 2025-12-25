<?php

namespace App\Orchid\Layouts\Order;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Layouts\Rows;
use App\Models\User;
use App\Models\Product;

class OrdersEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Relation::make('order.user_id')
                ->fromModel(User::class, 'name')
                ->title('Пользователь'),
            Relation::make('order.product_id')
                ->fromModel(Product::class, 'name')
                ->title('Товар'),
            Input::make('order.quantity')
                ->type('number')
                ->title('Количество'),
            Input::make('order.price')
                ->type('number')
                ->title('Цена'),
            Select::make('order.status')
                ->options(\App\Models\Order::statusOptions())
                ->title('Статус'),
        ];
    }
} 