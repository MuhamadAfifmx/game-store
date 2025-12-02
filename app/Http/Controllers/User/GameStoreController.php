<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class GameStoreController extends Controller
{
    public function index()
    {
        $games = Game::with('category')
            ->where('user_id', Auth::id())
            ->paginate(10);

        return view('user.game_store.index', compact('games'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('user.game_store.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'zip_file' => 'nullable|file|mimes:zip',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $zipPath = null;
        $imagePath = null;

        if ($request->hasFile('zip_file')) {
            $zipPath = $request->file('zip_file')->store('games', 'public');
        }

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('game_images', 'public');
        }

        Game::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'zip_path' => $zipPath,
            'image_path' => $imagePath,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('user.game_store.index')->with('success', 'Game berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $game = Game::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $categories = Category::all();
        return view('user.game_store.edit', compact('game', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $game = Game::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'zip_file' => 'nullable|file|mimes:zip',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('zip_file')) {
            $game->zip_path = $request->file('zip_file')->store('games', 'public');
        }

        if ($request->hasFile('image')) {
            $game->image_path = $request->file('image')->store('game_images', 'public');
        }

        $game->update([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'zip_path' => $game->zip_path,
            'image_path' => $game->image_path,
        ]);

        return redirect()->route('user.game_store.index')->with('success', 'Game berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $game = Game::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $game->delete();

        return redirect()->route('user.game_store.index')->with('success', 'Game berhasil dihapus!');
    }
}
