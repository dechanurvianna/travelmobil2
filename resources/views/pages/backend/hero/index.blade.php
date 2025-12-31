@extends('layouts.backend.app')

@section('title','Daftar Hero')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-12">
        <div class="card shadow p-4">
            <h4 class="mb-3">Daftar Hero</h4>

            <a href="{{ route('admin.hero.create') }}" class="btn btn-primary mb-3">Tambah Hero</a>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Is Active</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($heroes as $hero)
                        <tr>
                            <td>{{ $hero->id }}</td>
                            <td>
                                @if($hero->photo)
                                    <img src="{{ asset('storage/' . $hero->photo) }}" alt="{{ $hero->title }}" width="80">
                                @endif
                            </td>
                            <td>{{ $hero->title }}</td>
                            <td>{{ $hero->description }}</td>
                            <td>{{ $hero->is_active ? 'Aktif' : 'Non Aktif' }}</td>
                            <td>
                                <a href="{{ route('admin.hero.edit', $hero->id) }}" class="btn btn-sm btn-warning mb-1">Edit</a>

                                <form action="{{ route('admin.hero.destroy', $hero->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger mb-1">Delete</button>
                                </form>

                                @if($hero->is_active)
                                    <form action="{{ route('admin.hero.deactivate', $hero->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-secondary">Non Aktifkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
