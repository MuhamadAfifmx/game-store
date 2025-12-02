{{-- resources/views/user/games/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Game')

@section('content')
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ duration: 600, easing: 'ease-out-cubic', once: true });
        });
    </script>

    <style>
        .game-card {
            background: #1f2937;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .game-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }

        .game-img {
            width: 100%;
            height: 12rem;
            overflow: hidden;
            background: #374151;
        }
        .game-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform .5s ease;
        }
        .game-card:hover .game-img img {
            transform: scale(1.05);
        }

        .btn-icon {
            transition: transform .2s ease, color .2s ease;
        }
        .btn-icon:hover {
            transform: scale(1.2);
            color: #ffb600;
        }
    </style>

    <h2 class="text-3xl font-bold mb-4 text-yellow" data-aos="fade-down">Daftar Game</h2>

    {{-- Search Bar - diletakkan di bawah judul --}}
    <form action="{{ route('user.games.index') }}" method="GET" class="mb-8" data-aos="fade-down">
        <div class="flex items-center max-w-md">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full px-4 py-2 rounded-l-lg bg-gray-700 text-white placeholder-gray-400 focus:outline-none"
                   placeholder="Cari game...">
            <button type="submit"
                    class="px-4 py-2 bg-yellow text-black font-semibold rounded-r-lg hover:bg-yellow-500 transition">
                Cari
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @forelse($games as $game)
            <div class="game-card" data-aos="fade-up">
                <div class="game-img">
                    @if($game->image_url)
                        <img src="{{ $game->image_url }}" alt="{{ $game->title }}">
                    @endif
                </div>

                <div class="p-4 space-y-2">
                    <h3 class="text-xl font-semibold text-white truncate">{{ $game->title }}</h3>
                    <p class="text-gray-300 text-sm">{{ Str::limit($game->description, 60) }}</p>
                    <p class="text-yellow font-bold">Rp {{ number_format($game->price, 0, ',', '.') }}</p>
                </div>

                <div class="bg-gray-700 px-4 py-3 flex justify-between items-center">
                    <a href="{{ route('user.games.show', $game->id) }}"
                       class="text-yellow hover:underline text-sm btn-icon">
                        Detail
                    </a>

                    @php
                        $bought = $game->orders()
                                       ->where('user_id', Auth::id())
                                       ->where('status', 'completed')
                                       ->exists();
                    @endphp

                    @if(! $bought)
                        <form action="{{ route('cart.add', $game->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-icon text-yellow">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4m12-4l2 4m-6-4v6" />
                                </svg>
                            </button>
                        </form>
                    @else
                        <span class="text-gray-400 text-sm">Sudah Dibeli</span>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-400" data-aos="fade-up">Belum ada game tersedia.</p>
        @endforelse
    </div>

    @if(method_exists($games, 'links'))
        <div class="mt-8" data-aos="fade-up">
            {{ $games->appends(request()->query())->links() }}
        </div>
    @endif
@endsection
