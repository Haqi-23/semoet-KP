@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Edit Bahan Baku</h4>
        <a href="{{ route('bahans.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card p-4">
        <form action="{{ route('bahans.update', $bahan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('bahans.form')
            <button class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection
