{{-- resources/views/admin/categories/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Daftar Kategori')

@section('header', 'Daftar Kategori')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Semua Kategori</h2>
        <a href="{{ route('categories.create') }}" class="btn-yellow">Tambah Kategori</a>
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
                    <th class="py-3 px-6 text-left">Nama</th>
                    <th class="py-3 px-6 text-left">Deskripsi</th>
                    <th class="py-3 px-6 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr class="@if($loop->odd) bg-gray-800 @else bg-gray-700 @endif">
                        <td class="py-3 px-6">{{ $loop->iteration + ($categories->currentPage()-1)*$categories->perPage() }}</td>
                        <td class="py-3 px-6">{{ $cat->name }}</td>
                        <td class="py-3 px-6">{{ Str::limit($cat->description, 50) }}</td>
                        <td class="py-3 px-6">
                            <a href="{{ route('categories.edit', $cat->id) }}" class="text-yellow hover:underline">Edit</a> |
                            <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-yellow hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-3 px-6 text-center text-gray-400">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
@endsection
