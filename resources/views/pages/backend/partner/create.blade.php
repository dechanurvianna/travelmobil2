@extends('layouts.backend.app')

@section('title','Tambah Partner')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">
                <h4 class="mb-3">Tambah Partner</h4>

                <form action="{{ route('admin.partner.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- NAMA -->
                    <div class="mb-3">
                        <label class="form-label">Nama Partner</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <!-- LOGO -->
                    <div class="mb-3">
                        <label class="form-label">Logo Partner</label>
                        <input type="file" name="photo" class="form-control" required>
                    </div>

                    <!-- STATUS -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Non Aktif</option>
                        </select>
                    </div>

                    <!-- BUTTON -->
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.partner.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection