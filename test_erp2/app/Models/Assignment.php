<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_id', 'user_id', 'status'
    ];

    // Assignment → File
    public function file()
    {
        return $this->belongsTo(File::class);
    }

    // Assignment → Translator (User)
    public function translator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}