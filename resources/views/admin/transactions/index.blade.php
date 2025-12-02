@extends('layouts.admin')

@section('content')
<div class="container mx-auto py-8 px-4 text-white">
    <h2 class="text-2xl font-semibold mb-6">Daftar Transaksi Menunggu Konfirmasi</h2>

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
        <p class="text-gray-400">Tidak ada transaksi yang menunggu konfirmasi.</p>
    @else
        <div class="overflow-x-auto rounded-lg shadow-lg bg-gray-900">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-800 text-gray-300 uppercase text-left text-xs tracking-wider">
                        <th class="py-3 px-6 border-b border-gray-700">#</th>
                        <th class="py-3 px-6 border-b border-gray-700">User</th>
                        <th class="py-3 px-6 border-b border-gray-700">Game</th>
                        <th class="py-3 px-6 border-b border-gray-700">Metode</th>
                        <th class="py-3 px-6 border-b border-gray-700">Nomor Pembayaran</th>
                        <th class="py-3 px-6 border-b border-gray-700">Tanggal</th>
                        <th class="py-3 px-6 border-b border-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($orders as $idx => $order)
                    <tr class="border-b border-gray-700 hover:bg-gray-800 transition">
                        <td class="py-3 px-6">{{ $idx + 1 }}</td>
                        <td class="py-3 px-6">{{ $order->user->name }}</td>
                        <td class="py-3 px-6">{{ $order->game->title }}</td>
                        <td class="py-3 px-6 capitalize">{{ $order->payment_method }}</td>
                        <td class="py-3 px-6">{{ $order->payment_number }}</td>
                        <td class="py-3 px-6">{{ $order->created_at->format('d-m-Y H:i') }}</td>
                        <td class="py-3 px-6">
                            <form action="{{ route('admin.transactions.confirm', $order->id) }}" method="POST">
                                @csrf
                                <button 
                                    type="submit" 
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-1 rounded transition"
                                    onclick="return confirm('Yakin konfirmasi transaksi ini?');"
                                >
                                    Konfirmasi
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
