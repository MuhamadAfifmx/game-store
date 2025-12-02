<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class HistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil semua order milik user, urutkan terbaru
        $orders = Order::with('game')
                    ->where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('user.orders.history', compact('orders'));
    }
}
