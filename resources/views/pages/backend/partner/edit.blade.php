@extends('layouts.backend.app')

@section('title','Edit Partner')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">
                <h4 class="mb-3">Edit Partner</h4>

                <form action="{{ route('admin.partner.update',$partner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Partner</label>
                        <input type="text" name="name" class="form-control" value="{{ $partner->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Logo Saat Ini</label><br>
                        <img src="{{ asset('storage/'.$partner->photo) }}"
                             style="max-height:120px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ganti Logo</label>
                        <input type="file" name="photo" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $partner->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$partner->is_active ? 'selected' : '' }}>Non Aktif</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.partner.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection