<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'avatar',
        'bio',
        'website',
        'social_links'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'social_links' => 'array'
    ];

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Recipe::class, 'favorites')->withTimestamps();
    }

    public function likes()
    {
        return $this->belongsToMany(Recipe::class, 'likes')->withTimestamps();
    }

    public function subscribers()
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'author_id', 'subscriber_id');
    }

    public function subscriptions()
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'subscriber_id', 'author_id');
    }

    public function mealPlans()
    {
        return $this->hasMany(MealPlan::class);
    }

    public function hasLiked(Recipe $recipe)
    {
        return $this->likes()->where('recipe_id', $recipe->id)->exists();
    }

    public function hasFavorited(Recipe $recipe)
    {
        return $this->favorites()->where('recipe_id', $recipe->id)->exists();
    }

    public function isSubscribedTo(User $author)
    {
        return $this->subscriptions()->where('author_id', $author->id)->exists();
    }
}
