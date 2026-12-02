<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = [
        'user_id',
        'meal_type',
        'food_name',
        'quantity_g',
        'calories',
        'protein',
        'carbs',
        'fats',
        'sodium',
        'date',
    ];
}
