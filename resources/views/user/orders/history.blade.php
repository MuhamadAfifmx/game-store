@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4 text-white">
    <h2 class="text-3xl font-bold mb-6 text-white">Riwayat Transaksi</h2>

    @if(session('success'))
        <div class="bg-green-800 text-green-200 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-800 text-red-200 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($orders->isEmpty())
        <p class="text-gray-400">Belum ada transaksi.</p>
    @else
        <div class="overflow-x-auto rounded-lg shadow-lg bg-gray-900">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-800 text-gray-300 uppercase text-left text-xs tracking-wider">
                        <th class="py-3 px-6 border-b border-gray-700">#</th>
                        <th class="py-3 px-6 border-b border-gray-700">Game</th>
                        <th class="py-3 px-6 border-b border-gray-700">Metode</th>
                        <th class="py-3 px-6 border-b border-gray-700">Nomor Pembayaran</th>
                        <th class="py-3 px-6 border-b border-gray-700">Status</th>
                        <th class="py-3 px-6 border-b border-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $idx => $order)
                        <tr class="border-b border-gray-700 hover:bg-gray-800 transition">
                            <td class="py-3 px-6">{{ $idx + 1 }}</td>
                            <td class="py-3 px-6">{{ $order->game->title }}</td>
                            <td class="py-3 px-6 capitalize">{{ $order->payment_method }}</td>
                            <td class="py-3 px-6">{{ $order->payment_number }}</td>
                            <td class="py-3 px-6">
                                @if($order->status == 'waiting_confirmation')
                                    <span class="text-yellow-400 font-semibold">Menunggu Konfirmasi</span>
                                @elseif($order->status == 'completed')
                                    <span class="text-green-400 font-semibold">Selesai</span>
                                @else
                                    <span class="text-gray-400">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 flex gap-2 items-center">
                                @if($order->status == 'completed')
                                    <a href="{{ route('user.games.play', $order->game->id) }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 rounded transition">
                                        Mainkan
                                    </a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif

                                {{-- Tombol Cetak PDF hanya muncul jika status bukan pending --}}
                                @if($order->status !== 'pending')
                                    <a href="{{ route('orders.pdf', $order->id) }}" target="_blank" 
                                       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-1 rounded transition"
                                       title="Cetak Struk PDF">
                                        PDF
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
