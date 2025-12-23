<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Recipe $recipe)
    {
        $user = Auth::user();
        
        if ($user->hasLiked($recipe)) {
            $user->likes()->detach($recipe);
            $liked = false;
        } else {
            $user->likes()->attach($recipe);
            $liked = true;
        }

        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'liked' => $liked,
                'count' => $recipe->likes()->count()
            ]);
        }

        return back();
    }
}