<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'ingredients',
        'instructions',
        'cooking_time',
        'servings',
        'difficulty',
        'image',
        'user_id',
        'category_id',
        'is_published',
        'views',
        'slug'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes')->withTimestamps();
    }

    public function favoritedBy()
    {
        return $this->favorites()->count();
    }

    public function likedBy()
    {
        return $this->likes()->count();
    }

    public function getAverageRatingAttribute()
    {
        return $this->comments()->avg('rating') ?? 0;
    }

    // Поисковый scope
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('ingredients', 'like', "%{$search}%");
        });
    }

    // Фильтр по категории
    public function scopeByCategory($query, $categoryId)
    {
        if ($categoryId) {
            return $query->where('category_id', $categoryId);
        }
        return $query;
    }

    // Фильтр по сложности
    public function scopeByDifficulty($query, $difficulty)
    {
        if ($difficulty) {
            return $query->where('difficulty', $difficulty);
        }
        return $query;
    }

    // Фильтр по времени приготовления
    public function scopeByCookingTime($query, $maxTime)
    {
        if ($maxTime) {
            return $query->where('cooking_time', '<=', $maxTime);
        }
        return $query;
    }

    // Фильтр по рейтингу
    public function scopeByMinRating($query, $minRating)
    {
        if ($minRating) {
            return $query->whereHas('comments', function($q) use ($minRating) {
                $q->selectRaw('AVG(rating) as avg_rating')
                  ->havingRaw('AVG(rating) >= ?', [$minRating]);
            });
        }
        return $query;
    }

    public function getImageUrlAttribute()
{
    if ($this->image) {
        return asset('storage/' . $this->image);
    }
    
    return asset('images/default-recipe.jpg');
}
}