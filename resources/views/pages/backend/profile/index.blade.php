@extends('layouts.backend.app')

@section('title','Daftar Profile Admin')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-10">
        <div class="card shadow p-4">

            <div class="d-flex justify-content-between mb-3">
                <h4>Daftar Profile Admin</h4>
                <a href="{{ route('admin.profile.create') }}"
                   class="btn btn-primary">
                    Tambah Profile
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($profiles as $profile)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($profile->photo)
                                    <img src="{{ asset('storage/'.$profile->photo) }}"
                                         width="80"
                                         class="rounded">
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $profile->description }}</td>

                            <td>
                                <!-- EDIT -->
                                <a href="{{ route('admin.profile.edit', $profile->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('admin.profile.destroy', $profile->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus profile ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                Delete
                                </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
