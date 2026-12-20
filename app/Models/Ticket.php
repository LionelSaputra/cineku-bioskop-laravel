<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'user_id',
        'movie_id',
        'booking_code',
        'show_date',
        'show_time',
        'quantity',
        'total_price',
        'status',
    ];

    protected $casts = [
        'show_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
