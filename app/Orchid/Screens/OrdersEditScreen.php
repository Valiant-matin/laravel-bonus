<?php

namespace App\Orchid\Screens;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layout;
use Illuminate\Http\Request;
use App\Orchid\Layouts\Order\OrdersEditLayout;

class OrdersEditScreen extends Screen
{
    public $order;

    public function query(Order $order): array
    {
        return [
            'order' => $order,
        ];
    }

    public function name(): ?string
    {
        return $this->order->exists ? 'Редактировать заказ' : 'Добавить заказ';
    }

    public function description(): ?string
    {
        return 'Форма для создания или редактирования заказа';
    }

    public function commandBar(): array
    {
        return [
            Button::make($this->order->exists ? 'Сохранить' : 'Создать')
                ->icon('check')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            OrdersEditLayout::class,
        ];
    }

    public function save(Order $order, Request $request)
    {
        $data = $request->get('order');
        $order->fill($data)->save();
        return redirect()->route('platform.orders.list');
    }
} 