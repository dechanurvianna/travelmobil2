@extends('layouts.backend.app')

@section('title','Partners')

@section('content')
<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Partner Travel</h4>
        <a href="{{ route('admin.partner.create') }}" class="btn btn-primary">
            + Tambah Partner
        </a>
    </div>

    <div class="row g-4">
        @foreach($partners as $partner)
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm text-center h-100">

                    <!-- LOGO -->
                    <div class="p-3">
                        <img src="{{ asset('storage/'.$partner->photo) }}"
                             class="img-fluid"
                             style="max-height:120px; object-fit:contain;">
                    </div>

                    <!-- INFO -->
                    <div class="card-body">
                        <h6 class="mb-2">{{ $partner->name }}</h6>

                        @if($partner->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Non Aktif</span>
                        @endif
                    </div>

                    <!-- AKSI -->
                    <div class="card-footer bg-white d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.partner.edit',$partner->id) }}"
                           class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i>
                        </a>

                        <form action="{{ route('admin.partner.destroy',$partner->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus partner ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection