@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('header', 'Tambah Kategori')

@section('content')
    <div class="max-w-2xl mx-auto bg-gray-800 p-6 rounded shadow">
        <h2 class="text-2xl text-yellow font-semibold mb-4">Form Tambah Kategori</h2>

        @if($errors->any())
            <div class="bg-red-600 text-white p-4 rounded mb-4">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-white font-semibold mb-1">Nama Kategori</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow"
                    placeholder="Masukkan nama kategori"
                />
            </div>

            <div class="mb-4">
                <label for="description" class="block text-white font-semibold mb-1">Deskripsi (Opsional)</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="w-full px-3 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-yellow"
                    placeholder="Deskripsi singkat kategori"
                >{{ old('description') }}</textarea>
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
            </div>

            <div class="flex space-x-2">
                <button type="submit" class="px-6 py-2 bg-yellow text-black font-semibold rounded hover:bg-yellow-dark transition">Simpan</button>
                <a href="{{ route('categories.index') }}" class="px-6 py-2 bg-maroon text-white font-semibold rounded hover:bg-maroon-dark transition">Batal</a>
            </div>
        </form>
    </div>
@endsection
