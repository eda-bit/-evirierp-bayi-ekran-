@extends('layouts.app')

@section('content')
<h1>Yeni Proje Oluştur</h1>

<form action="{{ route('projects.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Başlık</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Not</label>
        <textarea name="note" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Öncelik</label>
        <select name="priority" class="form-control">
            <option value="acil">Acil</option>
            <option value="orta">Orta</option>
            <option value="normal" selected>Normal</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Oluştur</button>
</form>
@endsection