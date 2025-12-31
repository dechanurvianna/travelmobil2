@extends('layouts.backend.app')

@section('title','Upload Gallery')

@section('content')
<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Upload Foto Gallery</h5>
            <small class="text-muted">Tambahkan foto baru ke gallery website</small>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.gallery.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <!-- FOTO -->
                <div class="mb-3">
                    <label class="form-label">Foto Gallery</label>
                    <input type="file"
                           name="photo"
                           class="form-control"
                           accept="image/*"
                           required
                           onchange="previewImage(event)">
                </div>

                <!-- PREVIEW -->
                <div class="mb-3 text-center">
                    <img id="preview"
                         style="display:none; max-height:200px;"
                         class="rounded shadow">
                </div>

                <!-- TITLE -->
                <div class="mb-3">
                    <label class="form-label">Judul (Opsional)</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="Contoh: Armada Travel">
                </div>

                <!-- IS ACTIVE -->
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" selected>Aktif</option>
                        <option value="0">Non Aktif</option>
                    </select>
                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.gallery.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button class="btn btn-primary">
                        Upload
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>
@endsection
