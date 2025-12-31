@extends('layouts.backend.app')

@section('title','Gallery')

@section('content')
<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Gallery</h4>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
            <i class="fa fa-upload me-1"></i> Upload Foto
        </a>
    </div>

    @if($galleries->count() > 0)
    <div class="row g-4">
        @foreach($galleries as $item)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card shadow-sm h-100 border-0">

                {{-- FOTO --}}
                <img src="{{ asset('storage/'.$item->photo) }}"
                     class="img-fluid rounded-top"
                     style="height:180px; object-fit:cover;">

                {{-- BODY --}}
                <div class="card-body text-center">
                    <div class="fw-semibold mb-1">
                        {{ $item->title ?? 'Tanpa Judul' }}
                    </div>

                    @if($item->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Non Aktif</span>
                    @endif
                </div>

                {{-- FOOTER --}}
                <div class="card-footer bg-white border-0 d-flex justify-content-center gap-2 pb-3">

                    <a href="{{ route('admin.gallery.edit',$item->id) }}"
                       class="btn btn-sm btn-warning"
                       title="Edit">
                        <i class="fa fa-edit"></i>
                    </a>

                    {{-- DELETE --}}
                    <form method="POST"
                          action="{{ route('admin.gallery.destroy',$item->id) }}"
                          onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="Hapus">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>

                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
        <div class="alert alert-info text-center">
            Belum ada foto gallery.
        </div>
    @endif

</div>
@endsection
