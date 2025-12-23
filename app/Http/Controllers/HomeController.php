<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Recipe::where('is_published', true)
            ->with('category', 'user')
            ->inRandomOrder()
            ->limit(6)
            ->get();

        $popular = Recipe::where('is_published', true)
            ->orderBy('views', 'desc')
            ->limit(4)
            ->get();

        $categories = Category::withCount('recipes')->get();

        return view('home', compact('featured', 'popular', 'categories'));
    }
}