<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TelegramAuthController extends Controller
{
    public function login(Request $request)
    {
        $initData = $request->input('initData');

        $decodedInitData = urldecode($initData);
        parse_str($decodedInitData, $data);
        $userData = json_decode($data['user'], true);

        $user = User::where('telegram_chat_id', $userData['id'])->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 401);
        }

        Auth::login($user, true);

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }
}
