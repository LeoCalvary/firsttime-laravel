@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Catatan</h2>

    <form action="{{ route('catatan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Isi Catatan</label>
            <textarea name="isi" class="form-control" rows="5" required></textarea>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('catatan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection