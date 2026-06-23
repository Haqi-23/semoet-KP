@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Tambah Menu</h4>
    <form method="POST" action="{{ route('menus.store') }}">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Menu</label>
                <input name="nama_menu" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Harga Jual</label>
                <input name="harga_jual" class="form-control" type="number" step="0.01" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Harga Beli</label>
                <input name="harga_beli" class="form-control" type="number" step="0.01">
            </div>
            <!-- Stok and Satuan removed from form as requested -->
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
