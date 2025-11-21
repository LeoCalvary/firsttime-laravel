@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Catatan</h2>

    <a href="{{ route('catatan.create') }}" class="btn btn-primary mb-3">Tambah Catatan</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Isi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($catatans as $catatan)
                <tr>
                    <td>{{ $catatan->judul }}</td>
                    <td>{{ $catatan->isi }}</td>
                    <td>
                        <a href="{{ route('catatan.edit', $catatan->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('catatan.destroy', $catatan->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection