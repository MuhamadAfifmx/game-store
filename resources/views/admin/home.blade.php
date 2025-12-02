{{-- resources/views/admin/home.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin')

@section('content')
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <div class="mb-8 text-center" data-aos="fade-down">
        <h2 class="animate__animated animate__fadeInDown animate__fast text-4xl sm:text-5xl font-extrabold text-yellow">
            Selamat Datang, Admin {{ Auth::user()->name }}!
        </h2>
        <p class="mt-2 text-gray-300">Semoga harimu menyenangkan dan produktif!</p>
    </div>

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6 mb-12" data-aos="fade-up">
        <!-- Kategori Card -->
        <a href="{{ route('categories.index') }}"
           class="group block bg-maroon rounded-2xl p-6 shadow-lg transition-transform hover:scale-105 hover:shadow-2xl">
            <div class="flex items-center">
                <i class="fas fa-list-alt text-yellow text-4xl"></i>
                <div class="ml-4">
                    <h3 class="text-xl font-semibold text-white group-hover:text-yellow transition">Kategori</h3>
                    <p class="text-3xl font-bold text-white mt-2">{{ $categoryCount ?? 0 }}</p>
                </div>
            </div>
        </a>

        <!-- Game Card -->
        <a href="{{ route('games.index') }}"
           class="group block bg-yellow rounded-2xl p-6 shadow-lg transition-transform hover:scale-105 hover:shadow-2xl">
            <div class="flex items-center">
                <i class="fas fa-gamepad text-maroon text-4xl"></i>
                <div class="ml-4">
                    <h3 class="text-xl font-semibold text-black group-hover:text-maroon transition">Game</h3>
                    <p class="text-3xl font-bold text-black mt-2">{{ $gameCount ?? 0 }}</p>
                </div>
            </div>
        </a>
    </div>
@endsection
