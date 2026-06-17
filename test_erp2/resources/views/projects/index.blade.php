@extends('layouts.app')

@section('content')
<h1>Projeler</h1>
<a href="{{ route('projects.create') }}" class="btn btn-primary">Yeni Proje</a>

<table class="table">
    <thead>
        <tr>
            <th>Öncelik</th>
            <th>Başlık</th>
            <th>Oluşturan</th>
            <th>Dosya Sayısı</th>
            <th>Durum</th>
            <th>İşlem</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
        <tr>
            <td>
                @if($project->priority == 'acil')
                    <span class="badge bg-danger">Acil</span>
                @elseif($project->priority == 'orta')
                    <span class="badge bg-warning text-dark">Orta</span>
                @else
                    <span class="badge bg-success">Normal</span>
                @endif
            </td>
            <td>{{ $project->title }}</td>
            <td>{{ $project->creator->name ?? 'Belirtilmemiş' }}</td>
            <td>{{ $project->files->count() }}</td>
            <td>{{ $project->status }}</td>
            <td>
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">Düzenle</a>
                <a href="{{ route('files.create', $project) }}" class="btn btn-sm btn-success">Dosya Yükle</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection