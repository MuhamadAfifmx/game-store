{{-- resources/views/user/orders/index.blade.php --}}
@extends('layouts.app')

@section('title', 'My Games')

@section('content')
    <h2 class="text-3xl font-bold mb-6 text-yellow">My Games</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($orders as $order)
            <div class="bg-gray-800 rounded shadow overflow-hidden">
                {{-- Tampilkan Gambar Game --}}
                <img src="{{ $order->game->image_url }}" alt="{{ $order->game->title }}" class="w-full h-40 object-cover">

                <div class="p-4">
                    <h3 class="text-xl font-semibold text-white">{{ $order->game->title }}</h3>
                    <p class="text-gray-300 mt-2">{{ Str::limit($order->game->description, 60) }}</p>
                    <p class="text-yellow font-bold mt-3">
                        Rp {{ number_format($order->game->price, 0, ',', '.') }}
                    </p>
                </div>
                <div class="bg-gray-700 px-4 py-3 text-right">
                    <a href="{{ route('user.games.play', $order->game->id) }}" 
                       class="bg-yellow text-black text-sm font-semibold px-3 py-1 rounded hover:bg-yellow/80">
                        Play
                    </a>
                </div>
            </div>
        @empty
            <p class="text-gray-400">Anda belum membeli game apapun.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection
