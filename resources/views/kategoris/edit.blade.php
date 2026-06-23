@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Edit Kategori</h4>
    <form method="POST" action="{{ route('kategoris.update', $kategori) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input name="nama_kategori" class="form-control" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('kategoris.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
