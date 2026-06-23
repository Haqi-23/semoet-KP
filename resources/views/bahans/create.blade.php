@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Tambah Bahan Baku</h4>
        <a href="{{ route('bahans.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card p-4">
        <form action="{{ route('bahans.store') }}" method="POST">
            @csrf
            @include('bahans.form')
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
