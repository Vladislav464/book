<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function toggle(User $author)
    {
        $user = Auth::user();
        
        if ($user->isSubscribedTo($author)) {
            $user->subscriptions()->detach($author);
            $subscribed = false;
            $message = 'Вы отписались от автора';
        } else {
            $user->subscriptions()->attach($author);
            $subscribed = true;
            $message = 'Вы подписались на автора';
        }

        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'subscribed' => $subscribed,
                'message' => $message
            ]);
        }

        return back()->with('success', $message);
    }

    public function feed()
    {
        $user = Auth::user();
        $subscribedAuthors = $user->subscriptions()->pluck('author_id');
        
        $recipes = Recipe::whereIn('user_id', $subscribedAuthors)
            ->where('is_published', true)
            ->with('category', 'user')
            ->latest()
            ->paginate(12);

        return view('subscriptions.feed', compact('recipes'));
    }
}
