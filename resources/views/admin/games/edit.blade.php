{{-- resources/views/admin/games/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Edit Game')

@section('header', 'Edit Game')

@section('content')
    <div id="edit-game-form" class="max-w-2xl mx-auto bg-gray-800 p-6 rounded shadow">
        <h2 class="text-2xl text-yellow font-semibold mb-4">Form Edit Game</h2>

        @if($errors->any())
            <div class="bg-red-600 text-white p-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="block text-white font-semibold mb-1">Judul Game</label>
                <input type="text" name="title" id="title" value="{{ old('title', $game->title) }}"
                       class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-white font-semibold mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow"
                          placeholder="Deskripsi singkat game">{{ old('description', $game->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="price" class="block text-white font-semibold mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $game->price) }}"
                       class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow" required>
            </div>

            <div class="mb-4">
                <label for="category_id" class="block text-white font-semibold mb-1">Kategori</label>
                <select name="category_id" id="category_id"
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (old('category_id', $game->category_id) == $cat->id) ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="zip_file" class="block text-white font-semibold mb-1">Ganti File ZIP (Opsional)</label>
                <input type="file" name="zip_file" id="zip_file" accept=".zip"
                       class="w-full text-white bg-gray-700 py-2 px-3 rounded focus:outline-none focus:ring-yellow">
                <p class="text-gray-400 text-sm mt-1">Kosongkan jika tidak ingin mengganti ZIP.</p>
            </div>

            @if($game->zip_path)
                <div class="mb-4">
                    <label class="block text-white font-semibold mb-1">ZIP Saat Ini:</label>
                    <a href="{{ asset('storage/' . $game->zip_path) }}" class="text-yellow hover:underline" target="_blank">
                        {{ basename($game->zip_path) }}
                    </a>
                </div>
            @endif

            <div class="mb-4">
                <label for="image" class="block text-white font-semibold mb-1">Ganti Gambar (Opsional)</label>
                <input type="file" name="image" id="image" accept="image/*"
                       class="w-full text-white bg-gray-700 py-2 px-3 rounded focus:outline-none focus:ring-yellow">
                <p class="text-gray-400 text-sm mt-1">Kosongkan jika tidak ingin mengganti gambar.</p>
            </div>

            @if($game->image_path)
                <div class="mb-4">
                    <label class="block text-white font-semibold mb-1">Gambar Saat Ini:</label>
                    <img src="{{ $game->image_url }}" alt="Game Image" class="w-32 h-32 object-cover rounded border border-yellow">
                </div>
            @endif 

            <div class="flex space-x-2">
                <button type="submit" class="btn-yellow">Update</button>
                <a href="{{ route('games.index') }}" class="btn-maroon">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        window.onload = function () {
            const formSection = document.getElementById("edit-game-form");
            if (formSection) {
                formSection.scrollIntoView({ behavior: "smooth" });
            }
        };
    </script>
@endpush
