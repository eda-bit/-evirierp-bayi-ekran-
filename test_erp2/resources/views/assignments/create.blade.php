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
<h1>Çevirmen Ata - {{ $file->file_name }}</h1>

<form action="{{ route('assignments.store', $file) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Çevirmen Seç</label>
        <select name="user_id" class="form-control" required>
            @foreach($translators as $translator)
                <option value="{{ $translator->id }}">{{ $translator->name }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Ata</button>
</form>
@endsection