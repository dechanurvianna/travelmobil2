@extends('layouts.backend.app')

@section('title','Edit Sejarah')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow p-4">
                <h4 class="mb-3">Edit Sejarah</h4>
                <p class="text-muted">
                    Ubah judul, deskripsi, foto, atau status aktif sejarah.
                </p>

                <form action="{{ route('admin.sejarah.update', $sejarah->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- TITLE -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Sejarah</label>
                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control"
                               value="{{ old('title', $sejarah->title) }}"
                               required>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi Sejarah</label>
                        <textarea name="description"
                                  id="description"
                                  class="form-control"
                                  rows="4"
                                  required>{{ old('description', $sejarah->description) }}</textarea>
                    </div>

                    <!-- FOTO LAMA -->
                    @if($sejarah->photo)
                        <div class="mb-3">
                            <label class="form-label">Foto Lama</label><br>
                            <img id="oldPhoto" src="{{ asset('storage/' . $sejarah->photo) }}" alt="{{ $sejarah->title }}" class="img-fluid rounded mb-2">
                        </div>
                    @endif

                    <!-- FOTO BARU -->
                    <div class="mb-3">
                        <label for="photo" class="form-label">Ganti Foto Sejarah (Opsional)</label>
                        <input type="file"
                               name="photo"
                               id="photo"
                               class="form-control"
                               accept="image/*"
                               onchange="previewNewImage(event)">
                        <div class="mt-3">
                            <img id="photoPreview" src="#" alt="Preview Foto Baru" class="img-fluid rounded" style="display:none;">
                        </div>
                    </div>

                    <!-- IS ACTIVE -->
                    <div class="mb-3">
                        <label for="is_active" class="form-label">Status Aktif</label>
                        <select name="is_active" id="is_active" class="form-select" required>
                            <option value="1" {{ $sejarah->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$sejarah->is_active ? 'selected' : '' }}>Non Aktif</option>
                        </select>
                    </div>

                    <!-- TOMBOL -->
                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.sejarah.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewNewImage(event) {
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
