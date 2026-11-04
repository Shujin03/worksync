<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'user_id',
        'station',
        'date',
        'start_time',
        'end_time',
        'shift_type',
        'status',
    ];

    // Relasyon padulong sa User (Employee)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}