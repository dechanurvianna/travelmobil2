@extends('layouts.backend.app')

@section('title','Edit Gallery')

@section('content')
<div class="container mt-5" style="max-width:900px">

    <div class="card border-0 shadow-lg">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <h4 class="fw-bold">Edit Gallery</h4>
                <p class="text-muted mb-0">
                    Kelola foto yang tampil di halaman gallery
                </p>
            </div>

            <form action="{{ route('admin.gallery.update', $gallery->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- FOTO PREVIEW -->
                <div class="text-center mb-4">
                    <img id="previewImage"
                         src="{{ asset('storage/'.$gallery->photo) }}"
                         class="rounded shadow"
                         style="max-height:260px; object-fit:cover;">
                </div>

                <!-- UPLOAD FOTO BARU -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Ganti Foto (Opsional)
                    </label>
                    <input type="file"
                           name="photo"
                           class="form-control"
                           accept="image/*"
                           onchange="changePreview(event)">
                </div>

                <!-- TITLE -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Judul Foto (Opsional)
                    </label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $gallery->title) }}"
                           placeholder="Contoh: Armada Travel">
                </div>

                <!-- STATUS -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Status Tampil
                    </label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $gallery->is_active ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ !$gallery->is_active ? 'selected' : '' }}>
                            Non Aktif
                        </option>
                    </select>
                </div>

                <!-- ACTION -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.gallery.index') }}"
                       class="btn btn-outline-secondary">
                        ← Kembali
                    </a>

                    <button class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function changePreview(event) {
    const img = document.getElementById('previewImage');
    img.src = URL.createObjectURL(event.target.files[0]);
}
</script>
@endsection