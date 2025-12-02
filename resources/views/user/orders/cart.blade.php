{{-- resources/views/user/orders/cart.blade.php --}}
@extends('layouts.app')

@section('title', 'Keranjang Saya')

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Judul Halaman --}}
    <h2 class="text-3xl font-extrabold text-yellow mb-6">Keranjang Belanja</h2>

    {{-- Pesan Sukses/Error --}}
    @if(session('success'))
        <div class="bg-green-700 text-green-100 px-4 py-3 rounded-lg mb-6 shadow">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-700 text-red-100 px-4 py-3 rounded-lg mb-6 shadow">
            {{ session('error') }}
        </div>
    @endif

    @if($cartItems->isEmpty())
        {{-- Jika Keranjang Kosong --}}
        <div class="bg-gray-800 rounded-lg p-8 text-center shadow-md">
            <p class="text-gray-300 text-lg">Keranjang Anda kosong.</p>
            <a href="{{ route('user.games.index') }}" 
               class="mt-4 inline-block bg-yellow text-black font-semibold px-6 py-3 rounded-lg hover:bg-yellow/80 transition">
                Lihat Daftar Game
            </a>
        </div>
    @else
        {{-- Card Pembungkus Tabel --}}
        <div class="bg-gray-800 rounded-lg shadow-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                {{-- Header Tabel --}}
                <thead class="bg-gray-900">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Judul Game</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                {{-- Body Tabel --}}
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                @foreach($cartItems as $index => $order)
                    <tr class="hover:bg-gray-700 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-100">{{ $order->game->title }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-400 font-semibold">
                            Rp {{ number_format($order->game->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <form action="{{ route('cart.remove', $order->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-500 hover:text-red-400 transition"
                                        title="Hapus dari keranjang">
                                    {{-- Ikon tempat sampah --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M6 18L18 18M9 18V9m6 9V9M4 6h16M10 6V4h4v2" />
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                {{-- Baris Total --}}
                <tr class="bg-gray-900">
                    <td colspan="2" class="px-6 py-4 text-right text-sm font-semibold text-gray-200">Total</td>
                    <td class="px-6 py-4 text-sm font-semibold text-emerald-300">
                        Rp 
                        {{ number_format($cartItems->sum(fn($order) => $order->game->price), 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
                </tbody>
            </table>
        </div>

        {{-- Footer Card: Tombol Checkout --}}
        <div class="mt-6 flex justify-end">
            <a href="{{ route('cart.checkout.form') }}" 
               class="inline-flex items-center bg-emerald-500 text-white font-bold px-6 py-3 rounded-lg shadow hover:bg-emerald-600 transition">
                {{-- Ikon Checkout --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4m12-4l2 4m-6-4V7m0 10v4" />
                </svg>
                Lanjut ke Checkout
            </a>
        </div>
    @endif
</div>
@endsection
