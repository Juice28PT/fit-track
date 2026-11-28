<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseCatalog extends Model
{
    protected $fillable = [
        'name',
        'muscle_group',
        'media_url',
    ];
}
