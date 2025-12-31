@extends('layouts.backend.app')

@section('title','Daftar Sejarah')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Daftar Sejarah</h4>
            <a href="{{ route('admin.sejarah.create') }}" class="btn btn-primary">Tambah Sejarah</a>
        </div>

        <div class="row g-4">
            @foreach($sejarahs as $sejarah)
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        @if($sejarah->photo)
                            <img src="{{ asset('storage/' . $sejarah->photo) }}" class="card-img-top" alt="{{ $sejarah->title }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $sejarah->title }}</h5>
                            <p class="card-text">{{ Str::limit($sejarah->description, 100) }}</p>
                            <div class="mt-auto d-flex justify-content-between">
                                <a href="{{ route('admin.sejarah.edit', $sejarah->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.sejarah.destroy', $sejarah->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            ID: {{ $sejarah->id }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
