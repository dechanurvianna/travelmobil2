@extends('layouts.backend.app')

@section('title','Tambah Sejarah')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card shadow p-4">
            <h4 class="mb-3">Tambah Sejarah</h4>
            <p class="text-muted">
                Tambahkan judul, deskripsi, dan foto sejarah.
            </p>

            <form action="{{ route('admin.sejarah.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- TITLE -->
                <div class="mb-3">
                    <label for="title" class="form-label">Judul Sejarah</label>
                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control"
                           placeholder="Masukkan judul sejarah"
                           required>
                </div>

                <!-- DESCRIPTION -->
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi Sejarah</label>
                    <textarea name="description"
                              id="description"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan deskripsi sejarah"
                              required></textarea>
                </div>

                <!-- PHOTO -->
                <div class="mb-3">
                    <label for="photo" class="form-label">Foto Sejarah</label>
                    <input type="file"
                           name="photo"
                           id="photo"
                           class="form-control"
                           accept="image/*"
                           onchange="previewImage(event)"
                           required>
                    <div class="mt-3">
                        <img id="photoPreview" src="#" alt="Preview Foto" style="display:none; max-width:100%; height:auto; border-radius:8px;">
                    </div>
                </div>

                <!-- TOMBOL -->
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                    <a href="{{ route('admin.sejarah.index') }}" class="btn btn-secondary">Kembali</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('photoPreview');

    if(input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
}
</script>
@endsection
