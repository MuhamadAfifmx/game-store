@extends('layouts.admin')

@section('title', 'Tambah Game')

@section('header', 'Tambah Game')

@section('content')
    <div class="max-w-2xl mx-auto bg-gray-800 p-6 rounded shadow overflow-y-auto max-h-screen">
        <h2 class="text-2xl text-yellow font-semibold mb-4">Form Tambah Game</h2>

        @if($errors->any())
            <div class="bg-red-600 text-white p-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="title" class="block text-white font-semibold mb-1">Judul Game</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}"
                       class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-white font-semibold mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow"
                          placeholder="Deskripsi singkat game">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="price" class="block text-white font-semibold mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', 0) }}"
                       class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow" required>
            </div>

            <div class="mb-4">
                <label for="category_id" class="block text-white font-semibold mb-1">Kategori</label>
                <select name="category_id" id="category_id"
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="image" class="block text-white font-semibold mb-1">Gambar Game</label>
                <input type="file" name="image" id="image" accept="image/*"
                       class="w-full text-white bg-gray-700 py-2 px-3 rounded focus:outline-none focus:ring-yellow" required>
            </div>

            <div class="mb-4">
                <label for="zip_file" class="block text-white font-semibold mb-1">File ZIP Game</label>
                <input type="file" name="zip_file" id="zip_file" accept=".zip"
                       class="w-full text-white bg-gray-700 py-2 px-3 rounded focus:outline-none focus:ring-yellow" required>
            </div>

            <div class="flex space-x-2">
                <button type="submit" class="btn-yellow">Simpan</button>
                <a href="{{ route('games.index') }}" class="btn-maroon">Batal</a>
            </div>
        </form>
    </div>
@endsection
