<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'title', 'note', 'priority', 'status', 'created_by',
    ];

    // Project → Client (opsiyonel)
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // Project → Files (1 proje birden fazla dosya)
    public function files()
    {
        return $this->hasMany(File::class);
    }

    // Project → Oluşturan admin/idari personel
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}