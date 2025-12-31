@extends('layouts.backend.app')

@section('title','Tambah Hero')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card shadow p-4">
            <h4 class="mb-3">Tambah Hero</h4>
            <p class="text-muted">
                Tambahkan judul, deskripsi, foto hero, dan status aktif.
            </p>

            <form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- JUDUL -->
                <div class="mb-3">
                    <label for="title" class="form-label">Judul Hero</label>
                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control"
                           placeholder="Masukkan judul hero"
                           required>
                </div>

                <!-- DESKRIPSI -->
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi Hero</label>
                    <textarea name="description"
                              id="description"
                              class="form-control"
                              placeholder="Masukkan deskripsi hero"
                              rows="3"
                              required></textarea>
                </div>

                <!-- FOTO -->
                <div class="mb-3">
                    <label for="photo" class="form-label">Foto Hero</label>
                    <input type="file"
                           name="photo"
                           id="photo"
                           class="form-control"
                           accept="image/*"
                           required>
                </div>

                <!-- IS ACTIVE -->
                <div class="mb-3">
                    <label for="is_active" class="form-label">Status Aktif</label>
                    <select name="is_active" id="is_active" class="form-select" required>
                        <option value="1">Aktif</option>
                        <option value="0">Non Aktif</option>
                    </select>
                </div>

                <!-- TOMBOL SUBMIT -->
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                    <a href="{{ route('admin.hero.index') }}" class="btn btn-secondary">Lihat Daftar Hero</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
