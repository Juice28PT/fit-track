<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exercise extends Model
{
    protected $fillable = [
        'workout_id',
        'name',
        'muscle_group',
        'sets',
        'reps',
        'weight',
        'pr',
        'media_url',
    ];

    public function workout(): BelongsTo {
        return $this->belongsTo(Workout::class);
    }

    public function exerciseSets() {
        return $this->hasMany(exerciseSet::class)->orderBy('set_number');
    }
}
