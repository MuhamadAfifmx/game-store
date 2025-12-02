<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Game;
use App\Models\User;

class AdminHomeController extends Controller
{
    public function index()
    {
        $categoryCount = Category::count();
        $gameCount     = Game::count();
        $userCount     = User::where('role', 'user')->count();

        return view('admin.home', compact('categoryCount', 'gameCount', 'userCount'));
    }
}
