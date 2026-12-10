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
        'schedule_revised_at',
        'allow_early_clock_in',
    ];

    protected function casts(): array
    {
        return [
            'schedule_revised_at' => 'datetime',
            'allow_early_clock_in' => 'boolean',
        ];
    }

    // Relasyon padulong sa User (Employee)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Awtomatikong mupili kung Service Staff ba o Kitchen Staff base sa Station
    public function getStaffCategoryAttribute()
    {
        $serviceStations = [
            'Admin Cashier', 'Counter Op', 'Counter Cl', 'Food Warmer',
            'Dispatcher', 'Soda Tender', 'Jeds', 'Dining Annex',
            'Dining 2nd Floor', 'CIC', 'Maintenance'
        ];

        if (in_array($this->station, $serviceStations)) {
            return 'Service Staff';
        }

        return 'Kitchen Staff';
    }
}