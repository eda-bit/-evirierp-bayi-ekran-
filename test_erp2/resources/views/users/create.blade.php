@extends('layouts.app')

@section('content')
<div class="container">

<h2>Yeni Kullanıcı</h2>

<form method="POST" action="{{ route('users.store') }}">
@csrf

<div class="mb-3">
<label>Ad</label>
<input name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input name="email" type="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Şifre</label>
<input name="password" type="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Rol</label>
<select name="role" class="form-control">
    <option value="admin">Yönetici</option>
    <option value="staff">İdari</option>
    <option value="translator">Çevirmen</option>
    <option value="editor">Editör</option>
</select>
</div>

@if(auth()->user()->role == 'superadmin')
<div class="mb-3">
<label>Bayi</label>
<select name="tenant_id" class="form-control">
@foreach($tenants as $tenant)
<option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
@endforeach
</select>
</div>
@endif

<button class="btn btn-primary">Kaydet</button>

</form>
</div>
@endsection
