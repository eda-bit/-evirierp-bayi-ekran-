@extends('layouts.app')

@section('content')
<h1>Dosya Düzenle - {{ $file->file_name }}</h1>

<form action="{{ route('files.update', $file) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label class="form-label">Dosya Seç (Opsiyonel)</label>
        <input type="file" name="file" class="form-control">
        <small>Yeni dosya yüklemek istemiyorsanız boş bırakabilirsiniz</small>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Kaynak Dil</label>
        <input type="text" name="source_language" class="form-control" value="{{ $file->source_language }}" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Hedef Dil</label>
        <input type="text" name="target_language" class="form-control" value="{{ $file->target_language }}" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Kelime Sayısı</label>
        <input type="number" name="word_count" class="form-control" value="{{ $file->word_count }}">
    </div>
    
    <button type="submit" class="btn btn-primary">Güncelle</button>
</form>
@endsection