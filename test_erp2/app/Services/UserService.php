<?php

namespace App\Services;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function updateUser($editUser, $data, $authUser)
    {
        // 🔒 Tenant kontrolü
        if (
            $authUser->role !== 'superadmin' &&
            $editUser->tenant_id !== $authUser->tenant_id
        ) {
            abort(403, 'Yetkisiz erişim');
        }

        // 🔴 Son admin mi?
        if ($editUser->role === 'admin' && $data['role'] !== 'admin') {

            $adminCount = User::where('tenant_id', $editUser->tenant_id)
                ->where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($adminCount <= 1) {
                throw new \Exception('Sistemde en az 1 admin kalmalı');
            }
        }

        // 🔴 Son aktif admin pasif ediliyor mu?
        if ($editUser->role === 'admin' && $data['is_active'] == false) {

            $activeAdminCount = User::where('tenant_id', $editUser->tenant_id)
                ->where('role', 'admin')
                ->where('is_active', true)
                ->where('id', '!=', $editUser->id)
                ->count();

            if ($activeAdminCount < 1) {
                throw new \Exception('En az bir aktif admin kalmalı');
            }
        }

        // ✅ Güncelle
        $editUser->name = $data['name'];

        if (!empty($data['password'])) {
            $editUser->password = Hash::make($data['password']);
        }

        $editUser->role = $data['role'];
        $editUser->is_active = $data['is_active'];

        $editUser->save();

        return $editUser;
    }
}
