@extends('layouts.app')

@section('title', $game->title)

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
        /* Button Styles */
        .btn-yellow {
            background-color: #ffb600;
            color: #000;
            border: none;
            border-radius: .5rem;
            padding: .75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            transition: transform .2s ease, filter .2s ease;
        }
        .btn-yellow:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }
        /* Card Container */
        .detail-card {
            background: #1f2937; /* gray-800 */
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .detail-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(0,0,0,0.3);
        }
        /* Header image: no cropping */
        .detail-img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }
        /* Section separator */
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffb600;
            margin-bottom: .5rem;
        }
    </style>

    <div class="max-w-3xl mx-auto py-12 px-4">
        <div class="detail-card" data-aos="fade-up">
            @if($game->image_url)
                <img src="{{ $game->image_url }}"
                     alt="{{ $game->title }}"
                     class="detail-img">
            @endif

            <div class="p-6">
                {{-- Title & Category Badge --}}
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-extrabold text-white">{{ $game->title }}</h2>
                    <span class="inline-block bg-yellow text-black text-xs font-semibold px-2 py-1 rounded">
                        {{ $game->category->name }}
                    </span>
                </div>

                {{-- Price & Purchase Button --}}
                <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <p class="text-xl font-semibold text-yellow">
                        Rp {{ number_format($game->price, 0, ',', '.') }}
                    </p>
                    <div>
                        @if($hasBought)
                            <a href="{{ route('user.games.play', $game->id) }}"
                               class="btn-yellow">▶ Play Sekarang</a>
                        @else
                            <form action="{{ route('orders.store', $game->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-yellow">🛒 Beli Sekarang</button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Description --}}
                <div class="mb-6">
                    <h3 class="section-title">Deskripsi</h3>
                    <p class="text-gray-300 leading-relaxed">
                        {!! nl2br(e($game->description)) !!}
                    </p>
                </div>

                {{-- Back Link --}}
                <div class="text-right">
                    <a href="{{ route('user.games.index') }}"
                       class="text-gray-400 hover:text-yellow transition-colors">
                        ← Kembali ke Daftar Game
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
