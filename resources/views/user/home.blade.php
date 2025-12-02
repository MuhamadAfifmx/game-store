@extends('layouts.app')

@section('content')
<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- SwiperJS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });

        new Swiper('.swiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            },
            effect: 'fade',
            fadeEffect: { crossFade: true }
        });
    });
</script>

<style>
    .btn-yellow, .btn-maroon {
        border: none; border-radius: .5rem;
        padding: .5rem 1rem; font-size: .875rem; font-weight: 600;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .btn-yellow { background-color: #ffb600; color: #000; }
    .btn-yellow:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(255, 182, 0, 0.4); }

    .btn-maroon { background-color: #800000; color: #fff; }
    .btn-maroon:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(128, 0, 0, 0.5); }

    .shadow-card {
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .shadow-card:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 24px rgba(0,0,0,0.3);
    }

    .swiper {
        width: 100%;
        max-width: 1000px;
        height: 350px;
        margin: 0 auto 2rem;
        border-radius: 1.2rem;
        overflow: hidden;
    }

    .swiper-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .swiper-button-next, .swiper-button-prev {
        color: #ffb600;
    }

    .swiper-pagination-bullet {
        background: rgba(255, 255, 255, 0.5);
    }

    .swiper-pagination-bullet-active {
        background: #ffb600;
    }

    .game-card:hover .game-title {
        color: #ffb600;
    }

    .category-card:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
    }

    .bg-gelap {
        background: linear-gradient(to bottom, #121212, #1e1e1e);
    }
</style>

<div class="min-h-screen bg-gelap px-6 lg:px-20 py-10 text-gray-100">
    {{-- SLIDER --}}
    <div class="swiper mb-12" data-aos="fade-up">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="{{ asset('storage/iklan1.png') }}" alt="Iklan 1">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('storage/iklan2.png') }}" alt="Iklan 2">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('storage/iklan3.png') }}" alt="Iklan 3">
            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>

    {{-- HERO SECTION --}}
    <div class="text-center mb-12" data-aos="fade-down">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-yellow mb-4">
            Selamat Datang, <span class="capitalize">{{ Auth::user()->name }}</span>!
        </h1>
        <p class="max-w-2xl mx-auto text-lg text-gray-300 leading-relaxed">
            Temukan game favoritmu & nikmati pengalaman terbaik bersama <span class="text-yellow font-semibold">GameStore</span>.
        </p>
    </div>

    {{-- Navigasi --}}
    <div class="flex flex-wrap justify-center gap-6 mb-16" data-aos="zoom-in">
        <a href="{{ route('user.games.index') }}" class="btn-yellow">🎮 Lihat Daftar Game</a>
        <a href="{{ route('orders.history') }}" class="btn-maroon">🧾 Riwayat Pesanan</a>
    </div>

    {{-- Kategori --}}
    <div class="max-w-6xl mx-auto mb-20" data-aos="fade-up">
        <h2 class="text-3xl font-bold text-yellow mb-6">Kategori</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <a href="{{ route('user.home') }}">
                <div class="flex flex-col items-center p-6 rounded-2xl shadow-card category-card
                    bg-gradient-to-br {{ is_null($selectedCategory) ? 'from-yellow to-maroon text-black' : 'from-gray-800 to-gray-700 text-gray-200' }}">
                    <div class="w-20 h-20 mb-4 rounded-full bg-gray-600 flex items-center justify-center">
                        <span>All</span>
                    </div>
                    <span class="font-semibold">Semua</span>
                </div>
            </a>
            @foreach($categories as $category)
                <a href="{{ route('user.home.byCategory', $category->id) }}">
                    <div class="flex flex-col items-center p-6 rounded-2xl shadow-card category-card
                        bg-gradient-to-br {{ optional($selectedCategory)->id === $category->id ? 'from-yellow to-maroon text-black' : 'from-gray-800 to-gray-700 text-gray-200' }}">
                        <div class="w-20 h-20 mb-4 rounded-full overflow-hidden bg-gray-600 flex items-center justify-center">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}"
                                     alt="{{ $category->name }}"
                                     class="w-full h-full object-contain">
                            @else
                                <span class="text-sm text-gray-400">No Image</span>
                            @endif
                        </div>
                        <span class="font-semibold">{{ $category->name }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Game List --}}
    <div class="max-w-6xl mx-auto" data-aos="fade-up">
        <h2 class="text-3xl font-bold text-yellow mb-6">
            {{ optional($selectedCategory)->name ? "Kategori: {$selectedCategory->name}" : 'Game Populer' }}
        </h2>

        @if($games->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($games as $game)
                    <div class="group rounded-2xl overflow-hidden bg-gray-800 shadow-card game-card transition-transform duration-300 hover:-translate-y-2" data-aos="zoom-in">
                        <div class="relative w-full h-48 overflow-hidden bg-gray-900">
                            <img src="{{ $game->image_url }}"
                                 alt="{{ $game->title }}"
                                 class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                            <span class="absolute top-2 left-2 bg-yellow text-black text-xs font-semibold px-2 py-1 rounded">
                                {{ $game->category->name }}
                            </span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-white truncate game-title">{{ $game->title }}</h3>
                            <a href="{{ route('user.games.show', $game->id) }}"
                               class="btn-yellow mt-4 text-sm w-full text-center block">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <p class="text-gray-400 text-lg">Game kategori ini tidak ada 😔</p>
            </div>
        @endif
    </div>
</div>
@endsection
