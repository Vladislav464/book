<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->input('search', '');
        $categories = Category::all();
        
        $recipes = Recipe::where('is_published', true)
            ->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('ingredients', 'like', "%{$search}%");
            })
            ->with('category', 'user')
            ->latest()
            ->paginate(12);
        
        return view('search', compact('recipes', 'categories', 'search'));
    }
}
