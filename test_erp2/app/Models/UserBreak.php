<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserBreak extends Model
{
    protected $table = 'user_breaks';
    
    protected $fillable = [
        'user_id',
        'break_type_id',
        'start_time',
        'end_time',
        'remaining_seconds',
        'status'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function breakType()
    {
        return $this->belongsTo(BreakType::class);
    }
}