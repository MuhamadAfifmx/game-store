<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Category;

class UserHomeController extends Controller
{
    public function index(Request $request)
    {
        // jika tidak ada filter, ambil 8 terbaru
        $games = Game::with('category')->latest()->take(8)->get();
        $categories = Category::all();
        $selectedCategory = null;

        return view('user.home', compact('games', 'categories', 'selectedCategory'));
    }

    public function byCategory($id)
    {
        // ambil semua kategori untuk ditampilkan di sidebar/header
        $categories = Category::all();
        // ambil kategori yang dipilih (untuk misal menandai active)
        $selectedCategory = Category::findOrFail($id);
        // ambil game yang kategori_id = $id
        $games = Game::with('category')
                     ->where('category_id', $id)
                     ->get();

        return view('user.home', compact('games', 'categories', 'selectedCategory'));
    }
}
