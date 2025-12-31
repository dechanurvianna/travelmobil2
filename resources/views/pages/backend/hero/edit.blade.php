@extends('layouts.backend.app')

@section('title','Edit Hero')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card shadow p-4">
            <h4 class="mb-3">Edit Hero</h4>
            <p class="text-muted">
                Ubah judul, deskripsi, foto, atau status hero.
            </p>

            <form action="{{ route('admin.hero.update', $hero->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- JUDUL -->
                <div class="mb-3">
                    <label for="title" class="form-label">Judul Hero</label>
                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control"
                           value="{{ old('title', $hero->title) }}"
                           required>
                </div>

                <!-- DESKRIPSI -->
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi Hero</label>
                    <textarea name="description"
                              id="description"
                              class="form-control"
                              rows="3"
                              required>{{ old('description', $hero->description) }}</textarea>
                </div>

                <!-- FOTO LAMA -->
                @if($hero->photo)
                    <div class="mb-3">
                        <label class="form-label">Foto Lama</label><br>
                        <img src="{{ asset('storage/' . $hero->photo) }}" alt="{{ $hero->title }}" width="150">
                    </div>
                @endif

                <!-- FOTO BARU -->
                <div class="mb-3">
                    <label for="photo" class="form-label">Ganti Foto Hero (Opsional)</label>
                    <input type="file"
                           name="photo"
                           id="photo"
                           class="form-control"
                           accept="image/*">
                </div>

                <!-- IS ACTIVE -->
                <div class="mb-3">
                    <label for="is_active" class="form-label">Status Aktif</label>
                    <select name="is_active" id="is_active" class="form-select" required>
                        <option value="1" {{ $hero->is_active ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ !$hero->is_active ? 'selected' : '' }}>Non Aktif</option>
                    </select>
                </div>

                <!-- TOMBOL -->
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.hero.index') }}" class="btn btn-secondary">Kembali</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
