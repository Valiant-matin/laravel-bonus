<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\TextBlock;
use App\Models\User;
use App\Models\UserPointHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('telegram-app.products.index', compact('products'));
    }

    public function create()
    {
        return view('telegram-app.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index');
    }

    public function show($id)
    {
        $currentUser = Auth::user();
        $product = Product::where('id', $id)
            ->where('is_hidden', false)
            ->first();

        if (!$product) {
            return redirect()->route('home');
        }
        
        $userPoints = null;
        if ($currentUser) {
            $userPointsModel = $currentUser->userPoints;
            $userPoints = $userPointsModel ? $userPointsModel->points : 0;
        }

        $conditionsBlockOne = TextBlock::where('code', 'product_text')->first();

        return view('products.detail', compact('product', 'currentUser', 'userPoints', 'conditionsBlockOne'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('telegram-app.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('products.index');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index');
    }

    public function buyProduct(Request $request)
    {
        $productId = $request->input('productId');
        $currentUser = Auth::user();
        $product = Product::findOrFail($productId);
        $productPrice = $product->price;
        $userPointsModel = $currentUser->userPoints;
        if (!$userPointsModel || $userPointsModel->points < $productPrice) {
            return response()->json([
                'status' => 'error',
                'message' => 'Недостаточно баллов для покупки.',
            ], 400);
        }
        DB::transaction(function () use ($userPointsModel, $productId, $productPrice, $currentUser) {
            $userPointsModel->points -= $productPrice;
            $userPointsModel->save();
            DB::table('BasketLog')->insert([
                'user' => $currentUser->id,
                'product' => $productId,
                'color' => 'grey',
                'status' => 'В обработке',
                'created' => now(),
                'updated' => now(),
            ]);
        });
        return response()->json([
            'status' => 'success',
            'message' => 'Товар успешно куплен!',
            'userPoints' => $userPointsModel->points,
        ]);
    }

    public function buy(Request $request)
    {
        $productId = $request->input('product_id');
        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Необходима авторизация'], 401);
        }
        
        $product = Product::find($productId);
        $user = User::find($userId);
        
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Товар не найден'], 404);
        }
        
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Пользователь не найден'], 404);
        }
        
        // Проверяем достаточно ли баллов
        if ($user->userPoints->points < $product->price) {
            return response()->json(['success' => false, 'message' => 'Недостаточно баллов'], 400);
        }
        
        try {
            DB::beginTransaction();
            
            // Списываем баллы
            $user->userPoints->decrement('points', $product->price);
            
            // Добавляем запись в историю баллов
            UserPointHistory::create([
                'user_id' => $userId,
                'points' => -$product->price,
                'type' => 'debit',
                'product_id' => $productId
            ]);
            
            // Создаем заказ
            Order::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'price' => $product->price,
                'status' => 'pending'
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true, 
                'message' => 'Покупка успешно совершена! Менеджер свяжется с вами в ближайшее время.',
                'remaining_points' => $user->userPoints->points
            ]);
            
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Ошибка при совершении покупки'], 500);
        }
    }
}
