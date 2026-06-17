@extends('layouts.app')  {{-- admin.layout değil, layouts.app --}}

@section('content')
<div class="container-fluid mt-3">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Sistem Logları</h5>
                </div>
                <div class="card-body">
                    
                    <!-- Log Tablosu -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Kullanıcı</th>
                                    <th>İşlem</th>
                                    <th>Tablo</th>
                                    <th>IP</th>
                                    <th>Tarih</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                <tr>
                                    <td>{{ $log->id }}</td>
                                    <td>
                                        @if($log->user)
                                            {{ $log->user->name }}
                                        @else
                                            Bilinmiyor
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $log->action == 'create' ? 'success' : ($log->action == 'update' ? 'warning' : ($log->action == 'delete' ? 'danger' : 'info')) }}">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td>{{ $log->table_name ?? '-' }}</td>
                                    <td>{{ $log->ip_address ?? '-' }}</td>
                                    <td>{{ $log->created_at }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Henüz log kaydı bulunmuyor.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Sayfalama -->
                    @if(method_exists($logs, 'links'))
                    <div class="d-flex justify-content-end mt-3">
                        {{ $logs->links() }}
                    </div>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection