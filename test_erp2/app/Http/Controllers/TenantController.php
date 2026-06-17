<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('admin')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('tenants.create');
    }

    public function store(Request $request)
    {
        $tenant = Tenant::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'user_limit' => $request->user_limit,
            'company_phone' => $request->company_phone,
            'authorized_person' => $request->authorized_person,
            'is_active' => true,
        ]);

        User::create([
            'name' => $request->admin_name,
            'email' => $request->admin_email,
            'password' => Hash::make($request->admin_password),
            'tenant_id' => $tenant->id,
            'role' => 'admin',
            'is_active' => true,
        ]);

        return redirect()->route('bayiler.index')
            ->with('success', 'Bayi ve admin oluşturuldu');
    }

    public function edit($id)
    {
        $tenant = Tenant::findOrFail($id);
        return view('tenants.edit', compact('tenant'));
    }

    public function update(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);

        $tenant->update([
            'name' => $request->name,
            'user_limit' => $request->user_limit,
            'company_phone' => $request->company_phone,
            'authorized_person' => $request->authorized_person,
            'is_active' => $request->is_active ?? false,
        ]);

        return redirect('/bayiler')->with('success', 'Bayi güncellendi');
    }
}
