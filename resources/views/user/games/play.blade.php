{{-- resources/views/user/games/play.blade.php --}}
@extends('layouts.app')

@section('title', "Mainkan: {$game->title}")

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6 text-yellow">Mainkan: {{ $game->title }}</h2>

    {{-- Jika WebGL/GDevelop HTML5 --}}
    @if($gameType === 'webgl')
        <div class="w-full h-[80vh] bg-black rounded-lg overflow-hidden shadow-lg">
            <iframe 
                src="{{ asset($gameIndex) }}" 
                class="w-full h-full" 
                frameborder="0" 
                allow="autoplay; fullscreen; clipboard-write" 
                sandbox="allow-forms allow-pointer-lock allow-popups allow-same-origin allow-scripts allow-modals"
            ></iframe>
        </div>

    {{-- Jika Unity Standalone atau Build Desktop lain --}}
    @elseif($gameType === 'standalone')
        <div class="bg-gray-800 rounded-lg p-6 shadow-lg text-gray-200 space-y-6">
            <p class="text-lg">
                Game ini adalah build <span class="font-medium text-yellow">Unity Standalone</span> untuk Windows. 
                Anda tidak dapat memainkannya langsung di browser.
            </p>
            <p class="text-gray-400">
                Silakan unduh file executable dan jalankan di komputer Anda:
            </p>
            <a href="{{ asset($exePath) }}" 
               class="inline-flex items-center bg-yellow text-black font-semibold px-5 py-3 rounded-lg shadow hover:bg-yellow/80 transition"
               download
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M8 12l4 4m0 0l4-4m-4 4V4" />
                </svg>
                Unduh untuk Windows
            </a>
            <p class="text-sm text-gray-500">
                Setelah selesai mengunduh, ekstrak (jika perlu) dan klik file 
                <span class="font-semibold">{{ basename($exePath) }}</span> untuk memulai game.
            </p>
        </div>
    @else
        {{-- Seharusnya tidak pernah masuk ke sini --}}
        <p class="text-red-500">Tipe game tidak dikenali.</p>
    @endif
</div>
@endsection
