@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Bayiler</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Bayi Adı</th>
                    <th>Admin Email</th>
                    <th>Kullanıcı Limiti</th>
                    <th>Telefon</th>
                    <th>Yetkili</th>
                    <th>Durum</th>
                    <th style="width:120px">İşlem</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tenants as $tenant)
                <tr>
                    <td>{{ $tenant->name }}</td>
                    <td>{{ $tenant->admin?->email ?? '-' }}</td>
                    <td>{{ $tenant->user_limit }}</td>
                    <td>{{ $tenant->company_phone }}</td>
                    <td>{{ $tenant->authorized_person }}</td>
                    <td>
                        @if($tenant->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Pasif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('bayiler.edit', $tenant->id) }}"
                           class="btn btn-sm btn-primary">
                           Düzenle
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
