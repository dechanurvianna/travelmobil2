@extends('layouts.backend.app')

@section('title','Edit Profile')

@section('content')
<div class="container mt-4">
    <h4>Edit Profile</h4>

    <form action="{{ route('admin.profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="4">
{{ $profile->description }}
            </textarea>
        </div>

        <div class="mb-3">
            <label>Foto</label><br>
            @if($profile->photo)
                <img src="{{ asset('storage/'.$profile->photo) }}" width="100" class="mb-2">
            @endif
            <input type="file" name="photo" class="form-control">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.profile.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
