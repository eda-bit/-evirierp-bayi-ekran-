@extends('layouts.app')

@section('content')

<h1>Bayi Düzenle</h1>

<form method="POST" action="{{ route('bayiler.update', $tenant->id) }}">
    @csrf
    @method('PUT')

    <label>Bayi Adı</label><br>
    <input type="text" name="name" value="{{ $tenant->name }}"><br><br>

    <label>Kullanıcı Limiti</label><br>
    <input type="number" name="user_limit" value="{{ $tenant->user_limit }}"><br><br>

    <label>Şirket Telefonu</label><br>
    <input type="text" name="company_phone" value="{{ $tenant->company_phone }}"><br><br>

    <label>Yetkili Kişi</label><br>
    <input type="text" name="authorized_person" value="{{ $tenant->authorized_person }}"><br><br>

    <label>Durum</label><br>
    <select name="is_active">
        <option value="1" {{ $tenant->is_active ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ !$tenant->is_active ? 'selected' : '' }}>Pasif</option>
    </select><br><br>

    <button type="submit">Güncelle</button>
</form>
