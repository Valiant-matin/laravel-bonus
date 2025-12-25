<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\TextBlock;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->whereNotNull('status')
            ->with('product')
            ->orderByDesc('id')
            ->get();

        $statuses = \App\Models\Order::STATUSES;
        $conditionsBlockOne = TextBlock::where('code', 'order_text')->first();
        $currentUser = Auth::user();

        $colors = [
            'pending' => '#ff3939',
            'sent' => '#F2994A',
            'received' => '#27AE60'
        ];

        return view('orders.index', compact('orders', 'statuses', 'conditionsBlockOne', 'currentUser', 'colors'));
    }

    public function success()
    {
        $currentUser = Auth::user();

        return view('success', compact('currentUser'));
    }
}
