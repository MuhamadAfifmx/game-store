{{-- resources/views/admin/games/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Game')

@section('header', 'Daftar Game')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Semua Game</h2>
        <a href="{{ route('user.game_store.create') }}" class="btn-yellow">Tambah Game</a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-900 text-white rounded">
            <thead>
                <tr class="bg-maroon">
                    <th class="py-3 px-6 text-left">#</th>
                    <th class="py-3 px-6 text-left">Judul</th>
                    <th class="py-3 px-6 text-left">Kategori</th>
                    <th class="py-3 px-6 text-left">Harga</th>
                    <th class="py-3 px-6 text-left">ZIP</th>
                    <th class="py-3 px-6 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($games as $game)
                    <tr class="@if($loop->odd) bg-gray-800 @else bg-gray-700 @endif">
                        <td class="py-3 px-6">{{ $loop->iteration + ($games->currentPage()-1)*$games->perPage() }}</td>
                        <td class="py-3 px-6">{{ $game->title }}</td>
                        <td class="py-3 px-6">{{ $game->category->name }}</td>
                        <td class="py-3 px-6">Rp {{ number_format($game->price, 0, ',', '.') }}</td>
                        <td class="py-3 px-6">
                            @if($game->zip_path)
                                <a href="{{ asset('storage/' . $game->zip_path) }}" class="text-yellow hover:underline" target="_blank">Download ZIP</a>
                            @else
                                <span class="text-gray-500">Tidak ada</span>
                            @endif
                        </td>
                        <td class="py-3 px-6">
                            <a href="{{ route('user.game_store.edit', $game->id) }}" class="text-yellow hover:underline">Edit</a> |
                            <form action="{{ route('user.game_store.destroy', $game->id) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Yakin ingin menghapus game ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-yellow hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-3 px-6 text-center text-gray-400">Belum ada game.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $games->links() }}
    </div>
@endsection
