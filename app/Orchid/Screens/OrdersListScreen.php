<?php

namespace App\Orchid\Screens;

use App\Models\Order;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class OrdersListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'orders' => Order::orderBy('id', 'desc')->paginate(),
        ];
    }

    public function name(): ?string
    {
        return 'Заказы';
    }

    public function description(): ?string
    {
        return 'Список всех заказов';
    }

    public function commandBar(): iterable
    {
        return [
            \Orchid\Screen\Actions\Link::make('Добавить заказ')
                ->icon('plus')
                ->route('platform.orders.create')
                ->class('btn btn-primary'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('orders', [
                TD::make('id', 'ID')->sort()->alignCenter(),
                TD::make('user_id', 'Пользователь')
                    ->render(function (Order $order) {
                        return $order->user?->name ?? $order->user_id;
                    })
                    ->sort(),
                TD::make('product_id', 'Товар')
                    ->render(function (Order $order) {
                        $product = $order->product;
                        if (!$product || empty($product->photos)) {
                            return '<span class="text-muted">-</span>';
                        }
                        $html = '<div class="d-flex flex-wrap gap-1 align-items-center">';
                        $photos = array_slice($product->photos, 0, 3);
                        foreach ($photos as $photo) {
                            $html .= '<img src="' . $photo['url'] . '" alt="Фото товара" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">';
                        }
                        if (count($product->photos) > 3) {
                            $html .= '<div class="badge bg-secondary ms-1" style="font-size: 10px;">+' . (count($product->photos) - 3) . '</div>';
                        }
                        $html .= '<span style="margin-left:8px;">' . e($product->name ?? $order->product_id) . '</span>';
                        $html .= '</div>';
                        return $html;
                    })
                    ->sort(),
                TD::make('quantity', 'Кол-во')->sort()->alignRight(),
                TD::make('price', 'Цена')->sort()->alignRight(),
                TD::make('status', 'Статус')->sort()
                    ->render(function (Order $order) {
                        return \App\Models\Order::STATUSES[$order->status] ?? $order->status;
                    }),
                TD::make('created_at', 'Создан')->sort(),
                TD::make('actions', '')
                    ->render(function (Order $order) {
                        return \Orchid\Screen\Actions\Link::make('')
                            ->icon('pencil')
                            ->route('platform.orders.edit', $order)
                            ->class('btn btn-sm');
                    })
                    ->alignRight(),
            ]),
        ];
    }
} 