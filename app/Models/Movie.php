<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'genre',
        'duration',
        'age_rating',
        'director',
        'cast',
        'studio',
        'release_year',
        'price',
        'synopsis',
        'poster',
        'is_now_playing',
    ];

    protected $casts = [
        'is_now_playing' => 'boolean',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
