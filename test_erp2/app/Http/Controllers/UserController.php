<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // 🟢 Kullanıcı listesi
    public function index()
    {
        $authUser = Auth::user();

        if ($authUser->role === 'superadmin') {
            $users = User::with('tenant')->get();
        } else {
            $users = User::where('tenant_id', $authUser->tenant_id)->get();
        }

        return view('users.index', compact('users'));
    }

    // 🟢 Kullanıcı ekleme formu
    public function create()
    {
        $authUser = Auth::user();

        $tenants = $authUser->role === 'superadmin'
            ? Tenant::all()
            : Tenant::where('id', $authUser->tenant_id)->get();

        return view('users.create', compact('tenants'));
    }

    // 🟢 Kullanıcı kaydet
    public function store(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->role === 'superadmin'
            ? $request->tenant_id
            : $authUser->tenant_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:superadmin,admin,staff,translator,editor',
        ]);

        $aktifSayisi = User::where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->count();

        $limit = Tenant::find($tenantId)->user_limit;

        if ($aktifSayisi >= $limit) {
            return back()->with('error', "Kullanıcı limiti ({$limit}) dolu.");
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'tenant_id' => $tenantId,
            'role' => $request->role,
            'is_active' => true,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Kullanıcı oluşturuldu');
    }

    // 🟢 Kullanıcı düzenleme ekranı
    public function edit($id)
    {
        $authUser = Auth::user();
        $editUser = User::findOrFail($id);

        if (
            $authUser->role !== 'superadmin' &&
            $editUser->tenant_id !== $authUser->tenant_id
        ) {
            abort(403);
        }

        return view('users.edit', compact('editUser'));
    }

    // 🟢 Kullanıcı güncelle
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();
        $editUser = User::findOrFail($id);

        // 🔒 Yetki kontrolü
        if (
            $authUser->role !== 'superadmin' &&
            $editUser->tenant_id !== $authUser->tenant_id
        ) {
            abort(403);
        }

        // ❌ Admin kendi rolünü düşüremez
        if (
            $authUser->role === 'admin' &&
            $authUser->id === $editUser->id &&
            $request->role !== 'admin'
        ) {
            return back()->with('error', 'Kendi rolünüzü değiştiremezsiniz.');
        }

        // ❌ Son admin rolü düşürülemez
        if ($editUser->role === 'admin' && $request->role !== 'admin') {
            $adminSayisi = User::where('tenant_id', $editUser->tenant_id)
                ->where('role', 'admin')
                ->where('is_active', true)
                ->where('id', '!=', $editUser->id)
                ->count();

            if ($adminSayisi < 1) {
                return back()->with('error', 'En az bir admin kalmalı.');
            }
        }

        // ❌ Son aktif admin pasif edilemez
        if ($editUser->role === 'admin' && $request->is_active == false) {
            $aktifAdmin = User::where('tenant_id', $editUser->tenant_id)
                ->where('role', 'admin')
                ->where('is_active', true)
                ->where('id', '!=', $editUser->id)
                ->count();

            if ($aktifAdmin < 1) {
                return back()->with('error', 'En az bir aktif admin kalmalı.');
            }
        }

        // ✅ Güncelle
        $editUser->name = $request->name;
        if ($request->password) {
            $editUser->password = Hash::make($request->password);
        }

        if ($authUser->role === 'superadmin' || $authUser->id !== $editUser->id) {
            $editUser->role = $request->role;
        }

        $editUser->is_active = $request->is_active;
        $editUser->save();

        return redirect()->route('users.index')
            ->with('success', 'Kullanıcı güncellendi');
    }
}
