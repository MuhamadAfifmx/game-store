@extends('layouts.app')

@section('title', 'Edit Game')

@section('header', 'Edit Game')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-900 text-white p-8 rounded-2xl shadow-md border border-gray-700">
    <h2 class="text-2xl font-bold mb-6 text-yellow-400">Form Edit Game</h2>

    <form action="{{ route('user.game_store.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1 font-semibold text-white">Judul Game</label>
            <input type="text" name="title" value="{{ $game->title }}"
                class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-yellow-400"
                required>
        </div>

        <div>
            <label class="block mb-1 font-semibold text-white">Deskripsi</label>
            <textarea name="description" rows="4"
                class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-yellow-400"
                required>{{ $game->description }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-semibold text-white">Harga (Rp)</label>
            <input type="number" name="price" value="{{ $game->price }}"
                class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-yellow-400"
                required>
        </div>

        <div>
            <label class="block mb-1 font-semibold text-white">Kategori</label>
            <select name="category_id"
                class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-yellow-400"
                required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @if($game->category_id == $cat->id) selected @endif>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1 font-semibold text-white">Gambar (kosongkan jika tidak diubah)</label>
            <input type="file" name="image" accept="image/*"
                class="w-full text-white file:bg-yellow-400 file:text-black file:border-none file:py-2 file:px-4 file:rounded hover:file:bg-yellow-500">
        </div>

        <div>
            <label class="block mb-1 font-semibold text-white">File ZIP (kosongkan jika tidak diubah)</label>
            <input type="file" name="zip_file" accept=".zip"
                class="w-full text-white file:bg-yellow-400 file:text-black file:border-none file:py-2 file:px-4 file:rounded hover:file:bg-yellow-500">
        </div>

        <div class="pt-4">
            <button type="submit"
                class="bg-yellow-400 text-black px-6 py-2 rounded-lg font-semibold hover:bg-yellow-500 transition-all">
                Update Game
            </button>
        </div>
    </form>
</div>
@endsection
