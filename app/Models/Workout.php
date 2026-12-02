<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Workout extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'workout_mumber',
        'date',
        'status',
        'started_at',
        'ended_at',
        'duration_seconds',
    ];

    protected function casts(): array {
        return [
            'date'          => 'date',
            'started_at'    => 'datetime',
            'ended_at'      => 'datetime',
        ];
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function exercises() {
        return $this->hasMany(Exercise::class);
    }
}
