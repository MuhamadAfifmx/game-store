@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('header', 'Edit Kategori')

@section('content')
    <div class="max-w-lg mx-auto bg-gray-800 p-6 rounded shadow">
        <h2 class="text-2xl text-yellow font-semibold mb-4">Form Edit Kategori</h2>

        @if($errors->any())
            <div class="bg-red-600 text-white p-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-white font-semibold mb-1">Nama Kategori</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" 
                       class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-white font-semibold mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow"
                          placeholder="Opsional">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="block text-white font-semibold mb-1">Gambar Kategori (Opsional)</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/*"
                    class="w-full text-white bg-gray-700 rounded px-3 py-2 focus:outline-none focus:ring-yellow"
                />
                @if ($category->image)
                    <div class="mt-2">
                        <p class="text-white mb-1">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-32 h-32 object-cover rounded border">
                    </div>
                @endif
            </div>

            <div class="flex space-x-2">
                <button type="submit" class="btn-yellow">Update</button>
                <a href="{{ route('categories.index') }}" class="btn-maroon">Batal</a>
            </div>
        </form>
    </div>
@endsection
