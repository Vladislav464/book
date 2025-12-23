<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'start_date',
        'end_date',
        'days'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'days' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRecipeForDay($day, $mealType)
    {
        $days = $this->days;
        return Recipe::find($days[$day][$mealType] ?? null);
    }
}   
