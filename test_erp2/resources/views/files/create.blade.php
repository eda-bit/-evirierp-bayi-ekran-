@extends('layouts.app')

@section('content')
<h1>Projeler</h1>
<a href="{{ route('projects.create') }}" class="btn btn-primary">Yeni Proje</a>

<table class="table">
    <thead>
        <tr>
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
            <td>{{ $project->title }}</td>
            <td>{{ $project->creator->name }}</td>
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
@extends('layouts.app')

@section('content')
<h1>Dosya Yükle - {{ $project->title }}</h1>

<form action="{{ route('files.store', $project) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">Dosya Seç</label>
        <input type="file" name="file" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kaynak Dil</label>
        <input type="text" name="source_language" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Hedef Dil</label>
        <input type="text" name="target_language" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kelime Sayısı</label>
        <input type="number" name="word_count" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Yükle</button>
</form>
@endsection