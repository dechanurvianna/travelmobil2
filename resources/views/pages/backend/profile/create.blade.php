@extends('layouts.backend.app')

@section('title','Tambah Profile')

@section('content')
<div class="container mt-4">
    <h4>Tambah Profile</h4>

    <form action="{{ route('admin.profile.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.profile.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
