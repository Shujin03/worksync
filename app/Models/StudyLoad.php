<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyLoad extends Model
{
    protected $fillable = [
        'user_id',
        'subject_code',
        'subject_title',
        'day_of_week',
        'start_time',
        'end_time',
        'attachment_path',
        'approval_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}