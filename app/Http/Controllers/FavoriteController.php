<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $recipes = Auth::user()->favorites()->with('category', 'user')->paginate(12);
        return view('favorites.index', compact('recipes'));
    }
    
    public function toggle(Recipe $recipe)
    {
        $user = Auth::user();
        
        if ($user->favorites()->where('recipe_id', $recipe->id)->exists()) {
            $user->favorites()->detach($recipe->id);
            $message = 'Рецепт удален из избранного';
        } else {
            $user->favorites()->attach($recipe->id);
            $message = 'Рецепт добавлен в избранное';
        }
        
        return back()->with('success', $message);
    }
}