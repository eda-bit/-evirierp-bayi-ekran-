@extends('layouts.app')

@section('content')

<h1>Kullanıcı Düzenle</h1>

<form method="POST" action="{{ route('users.update', $editUser->id) }}">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Ad</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name', $editUser->name) }}">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', $editUser->email) }}">
    </div>

    <div class="mb-3">
        <label>Rol</label>
        <select name="role" class="form-select">
            <option value="admin" {{ $editUser->role == 'admin' ? 'selected' : '' }}>Yönetici</option>
            <option value="staff" {{ $editUser->role == 'staff' ? 'selected' : '' }}>İdari Personel</option>
            <option value="translator" {{ $editUser->role == 'translator' ? 'selected' : '' }}>Çevirmen</option>
            <option value="editor" {{ $editUser->role == 'editor' ? 'selected' : '' }}>Editör</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Durum</label>
        <select name="is_active" class="form-select">
            <option value="1" {{ $editUser->is_active ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ !$editUser->is_active ? 'selected' : '' }}>Pasif</option>
        </select>
    </div>

    <button class="btn btn-primary">Kaydet</button>

</form>

@endsection
