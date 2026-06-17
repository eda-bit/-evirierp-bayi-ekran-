<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'user_limit',
        'company_phone',
        'authorized_person',
        'is_active',
    ];

    // 🔗 Bu bayiye ait tüm kullanıcılar
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // 👤 Her bayinin 1 admin'i
    public function admin()
    {
        return $this->hasOne(User::class)->where('role', 'admin');
    }
}
