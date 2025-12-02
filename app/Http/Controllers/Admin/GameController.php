<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    // Tampilkan semua game (admin)
    public function index()
    {
        $games = Game::with('category')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.games.index', compact('games'));
    }

    // Form tambah game
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.games.create', compact('categories'));
    }

    // Simpan game baru
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'zip_file'    => 'required|mimes:zip',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Siapkan data dasar
        $data = [
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'category_id' => $request->category_id,
        ];

        // Simpan file ZIP
        $data['zip_path'] = $request->file('zip_file')->store('games', 'public');

        // Simpan gambar jika ada
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('games/images', 'public');
        }

        // Buat record game
        Game::create($data);

        return redirect()->route('games.index')->with('success', 'Game berhasil ditambahkan.');
    }

    // Form edit game
    public function edit(Game $game)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.games.edit', compact('game', 'categories'));
    }

    // Update game
    public function update(Request $request, Game $game)
    {
        // Validasi
        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'zip_file'    => 'nullable|mimes:zip',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        // Data update
        $data = [
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'category_id' => $request->category_id,
        ];

        // Ganti ZIP jika perlu
        if ($request->hasFile('zip_file')) {
            if ($game->zip_path && Storage::disk('public')->exists($game->zip_path)) {
                Storage::disk('public')->delete($game->zip_path);
            }
            $data['zip_path'] = $request->file('zip_file')->store('games', 'public');
        }

        // Ganti gambar jika perlu
        if ($request->hasFile('image')) {
            if ($game->image_path && Storage::disk('public')->exists($game->image_path)) {
                Storage::disk('public')->delete($game->image_path);
            }
            $data['image_path'] = $request->file('image')->store('games/images', 'public');
        }

        // Update record
        $game->update($data);

        return redirect()->route('games.index')->with('success', 'Game berhasil diperbarui.');
    }

    // Hapus game
    public function destroy(Game $game)
    {
        // Hapus file ZIP
        if ($game->zip_path && Storage::disk('public')->exists($game->zip_path)) {
            Storage::disk('public')->delete($game->zip_path);
        }

        // Hapus gambar
        if ($game->image_path && Storage::disk('public')->exists($game->image_path)) {
            Storage::disk('public')->delete($game->image_path);
        }

        // Delete
        $game->delete();

        return redirect()->route('games.index')->with('success', 'Game berhasil dihapus.');
    }
}
