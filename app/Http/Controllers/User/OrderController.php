<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Game;
use Illuminate\Support\Facades\Auth;
use PDF; // alias dari Dompdf via Barryvdh

class OrderController extends Controller
{
    // Simpan pembelian (beli game)
    public function store(Request $request, Game $game)
    {
        // Cek dulu apakah user sudah beli sebelumnya
        $already = Order::where('user_id', Auth::id())
            ->where('game_id', $game->id)
            ->where('status', 'completed')
            ->exists();

        if ($already) {
            return redirect()->back()->with('error', 'Anda sudah membeli game ini.');
        }

        // Simulasi pembelian (langsung completed). Jika nanti mau tambah payment gateway, bagian ini perlu diubah.
        Order::create([
            'user_id' => Auth::id(),
            'game_id' => $game->id,
            'status' => 'completed',
        ]);

        return redirect()->route('orders.index')->with('success', 'Pembelian berhasil. Game sudah ditambahkan ke My Games.');
    }

    // Daftar game yang sudah dibeli (My Games)
    public function index()
    {
        $orders = Order::with('game')
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('user.orders.index', compact('orders'));
    }

       public function history()
    {
        $user = Auth::user();
        $orders = Order::with('game')
            ->where('user_id', $user->id)
            ->whereIn('status', ['waiting_confirmation', 'completed'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.orders.history', compact('orders'));
    }

     public function play($gameId)
    {
        $user = Auth::user();

        // Pastikan order dengan status completed memang milik user & game sesuai
        $order = Order::where('user_id', $user->id)
            ->where('game_id', $gameId)
            ->where('status', 'completed')
            ->first();

        if (!$order) {
            return redirect()->route('orders.history')
                ->with('error', 'Anda belum menyelesaikan transaksi untuk game ini.');
        }

        // Jika sudah, tampilkan halaman play (misal streaming/download)
        $game = $order->game;
        return view('user.games.play', compact('game'));
    }

    public function downloadPdf($orderId)
{
    $order = Order::with('game')->findOrFail($orderId);

    // Validasi apakah user boleh mengakses order ini, misalnya:
    if ($order->user_id != auth()->id()) {
        abort(403);
    }

    // Data untuk PDF
    $data = [
        'order' => $order,
    ];

    $pdf = PDF::loadView('user.orders.invoice_pdf', $data);

    return $pdf->download('struk_order_'.$order->id.'.pdf');
}
}
