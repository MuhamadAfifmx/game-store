<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Game;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class CartController extends Controller
{
    // Tampilkan halaman Cart: daftar pesanan dengan status "pending"
    public function index()
    {
        $user = Auth::user();
        $cartItems = Order::with('game')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->get();

        return view('user.orders.cart', compact('cartItems'));
    }

    // Tambah game ke Cart (status = "pending")
    public function add(Game $game)
    {
        $user = Auth::user();

        // Cek apakah game ini sudah ada di cart dengan status "pending"
        $existing = Order::where('user_id', $user->id)
            ->where('game_id', $game->id)
            ->where('status', 'pending')
            ->first();

        if (!$existing) {
            Order::create([
                'user_id' => $user->id,
                'game_id' => $game->id,
                'status'  => 'pending',
            ]);
        }

        return redirect()->route('cart.index')
                         ->with('success', 'Game berhasil ditambahkan ke cart.');
    }

    // Hapus item di cart
    public function remove(Order $order)
    {
        $user = Auth::user();
        // Pastikan hanya user yang sama dan status pending
        if ($order->user_id == $user->id && $order->status == 'pending') {
            $order->delete();
            return back()->with('success', 'Item berhasil dihapus dari cart.');
        }

        return back()->with('error', 'Tidak dapat menghapus item.');
    }

    // Tampilkan form Checkout (pilih payment_method & payment_number)
    public function showCheckoutForm()
    {
        $user = Auth::user();
        $cartItems = Order::with('game')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                             ->with('error', 'Cart kosong. Tambahkan game dulu.');
        }

        return view('user.orders.checkout', compact('cartItems'));
    }

    // Proses Checkout: simpan payment_method & payment_number, ubah status -> waiting_confirmation
    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:gopay,dana,ovo',
            'payment_number' => 'required|string',
        ]);

        $user = Auth::user();
        $cartItems = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->get();

        foreach ($cartItems as $order) {
            $order->status = 'waiting_confirmation';
            $order->payment_method = $request->payment_method;
            $order->payment_number = $request->payment_number;
            $order->save();
        }

        return redirect()->route('orders.history')
            ->with('success', 'Checkout berhasil. Silakan tunggu konfirmasi admin.');
    }

    public function store(Request $request)
{
    $userId = Auth::id();
    $gameId = $request->input('game_id');

    // Cek apakah game sudah ada di cart user
    $existing = Cart::where('user_id', $userId)
                    ->where('game_id', $gameId)
                    ->first();

    if ($existing) {
        // Kalau sudah ada, bisa tambahkan quantity
        $existing->quantity += 1;
        $existing->save();

        return redirect()->back()->with('success', 'Jumlah game di cart ditambahkan.');
    }

    // Kalau belum ada, masukkan sebagai item baru
    Cart::create([
        'user_id' => $userId,
        'game_id' => $gameId,
        'quantity' => 1,
    ]);

    return redirect()->back()->with('success', 'Game berhasil ditambahkan ke cart.');
}
}
