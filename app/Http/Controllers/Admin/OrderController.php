<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // List semua transaksi yang status = waiting_confirmation
    public function index()
    {
        $orders = Order::with(['game', 'user'])
            ->where('status', 'waiting_confirmation')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.transactions.index', compact('orders'));
    }

    // Konfirmasi pembayaran (ubah status -> completed)
    public function confirm(Order $order)
    {
        if ($order->status !== 'waiting_confirmation') {
            return back()->with('error', 'Transaksi tidak bisa dikonfirmasi.');
        }

        $order->status = 'completed';
        $order->save();

        return back()->with('success', 'Transaksi ID #' . $order->id . ' berhasil dikonfirmasi.');
    }
}
