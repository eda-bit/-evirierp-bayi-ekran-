<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BreakType extends Model
{
    protected $table = 'break_types';
    
    protected $fillable = [
        'name',
        'duration',
        'is_active'
    ];

    public function userBreaks()
    {
        return $this->hasMany(UserBreak::class, 'break_type_id');
    }
}