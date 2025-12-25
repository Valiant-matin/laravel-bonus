<?php

namespace App\Http\Controllers;

use App\Models\Rank;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\UserPointHistory;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    public function telegramIndex(Request $request)
    {
        $query = Product::query()->where('is_hidden', false)->orderBy('price');

        if ($request->has('categoryId') && !empty($request->categoryId)) {
            $query->where('categoryId', $request->categoryId);
        }

        $products = $query->get();

        if ($request->ajax()) {
            return response()->json(['products' => $products]);
        }

        $categories = Category::all();
        $rangs = Rank::all();
        $currentUser = Auth::user();

        // Получаем баллы пользователя из таблицы user_points
        $points = optional($currentUser->userPoints)->points ?? 0;
        $currentRank = $this->getUserRank($points);

        return view('index', compact('products', 'categories', 'currentUser', 'rangs', 'points', 'currentRank'));
    }

    public function getUserRank($points)
    {
        $rank = Rank::where('points', '<=', $points)
            ->orderBy('points', 'desc')
            ->first();

        if (!$rank) {
            return null;
        }

        return $rank;
    }

    public function account(Request $request)
    {
        $currentUser = Auth::user();
        $points = optional($currentUser->userPoints)->points ?? 0;

        // Получаем заказы пользователя
        $orders = \App\Models\Order::where('user_id', $currentUser->id)
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();

        $data = [
            'rangs' => Rank::orderBy('points', 'desc')->get(),
            'currentUser' => $currentUser,
            'currentRank' => $this->getUserRank($points),
            'points' => $points,
            'users' => $this->getTopUsers(),
            'achievementsHistory' => $achievementsHistory,
            'activitiesHistory' => $activitiesHistory,
            'orders' => $orders,
        ];

        $currentUser->position = $this->getUserPosition($points);

        return view('account.index', $data);
    }

    private function getTopUsers()
    {
        $users = User::join('user_points', 'users.id', '=', 'user_points.user_id')
            ->select('users.*', 'user_points.points')
            ->orderBy('user_points.points', 'desc')
            ->take(5)
            ->get();

        $users->transform(function ($user) {
            $user->currentRank = $this->getUserRank($user->points);
            return $user;
        });

        return $users;
    }

    private function getUserPosition($points)
    {
        return User::join('user_points', 'users.id', '=', 'user_points.user_id')
            ->where('user_points.points', '>', $points)
            ->count() + 1;
    }

    private function getUserHistory($userId, $sourceType)
    {
        return UserPointHistory::where('user_id', $userId)
            ->where('type', 'credit')
            ->where('source_type', $sourceType)
            ->orderBy('created_at', 'desc')
            ->paginate(3);
    }

    private function getHistoryResponse(Request $request, $sourceType, $viewName)
    {
        $currentUser = Auth::user();

        $history = $this->getUserHistory($currentUser->id, $sourceType, $request);
        $html = view($viewName, compact('history'))->render();

        return response()->json([
            'html' => $html,
            'hasMorePages' => $history->hasMorePages(),
            'currentPage' => $history->currentPage(),
            'lastPage' => $history->lastPage()
        ]);
    }
}
