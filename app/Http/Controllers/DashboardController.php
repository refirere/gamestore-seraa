<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGames = Game::count();
        $featuredGames = Game::where('is_featured', true)->count();
        $totalStock = Game::sum('stock');
        $games = Game::latest()->get();

        return view('dashboard', compact('totalGames', 'featuredGames', 'totalStock', 'games'));
    }
}