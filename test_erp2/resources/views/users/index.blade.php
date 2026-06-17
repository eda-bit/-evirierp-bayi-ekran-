@extends('layouts.users')
@section('content')

{{-- HATA / BAŞARI --}}
@if(session('error'))
    <div style="color:red; font-weight:bold;">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div style="color:green; font-weight:bold;">
        {{ session('success') }}
    </div>
@endif

<br>

{{-- KULLANICI EKLE BUTONU --}}
@php
    $authUser = auth()->user();
@endphp

@if($authUser->role == 'superadmin' || $authUser->role == 'admin')
    <a href="{{ route('users.create') }}"
       style="padding:8px 12px; background:#0d6efd; color:#fff; text-decoration:none; border-radius:5px;">
        + Yeni Kullanıcı
    </a>
@endif

<br><br>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr style="background:#f2f2f2;">
        <th>Ad</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Durum</th>

        @if($authUser->role == 'superadmin')
            <th>Bayi</th>
        @endif

        <th>İşlem</th>
    </tr>

@foreach($users as $user)
    {{-- NORMAL USER SADECE KENDİNİ GÖRÜR --}}
    @if(
        $authUser->role == 'staff' ||
        $authUser->role == 'translator' ||
        $authUser->role == 'editor'
    )
        @if($authUser->id != $user->id)
            @continue
        @endif
    @endif

<tr>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>

    <td>
        @switch($user->role)
            @case('superadmin') Süper Admin @break
            @case('admin') Yönetici @break
            @case('staff') İdari Personel @break
            @case('translator') Çevirmen @break
            @case('editor') Editör @break
        @endswitch
    </td>

    <td>
        @if($user->is_active)
            <span style="color:green; font-weight:bold;">Aktif</span>
        @else
            <span style="color:red; font-weight:bold;">Pasif</span>
        @endif
    </td>

    @if($authUser->role == 'superadmin')
        <td>{{ $user->tenant->name ?? '-' }}</td>
    @endif

    <td>
        {{-- DÜZENLE --}}
        @if(
            $authUser->role == 'superadmin' ||
            ($authUser->role == 'admin' && $authUser->tenant_id == $user->tenant_id)
        )
            <a href="{{ route('users.edit', $user->id) }}">Düzenle</a>
        @endif
    </td>
</tr>
@endforeach


</table>
@endsection