@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Laporan Penjualan</h4>
    <div class="card p-4 mb-4">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div class="col-md-4 align-self-end">
                <button class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
    <div class="card p-4">
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Rekening</th></tr></thead>
            <tbody>
                @foreach($laporan as $penjualan)
                    <tr>
                        <td>{{ ($laporan->currentPage() - 1) * $laporan->perPage() + $loop->iteration }}</td>
                        <td>{{ $penjualan->tanggal }}</td>
                        <td>Rp {{ number_format($penjualan->total,0,',','.') }}</td>
                        <td>{{ $penjualan->metode_pembayaran }}</td>
                        <td>{{ $penjualan->rekening ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-end mt-3">
            @if($laporan->onFirstPage())
                @if($laporan->hasMorePages())
                    <a href="{{ $laporan->nextPageUrl() }}" class="btn btn-primary">Next</a>
                @endif
            @else
                <div>
                    <a href="{{ $laporan->previousPageUrl() }}" class="btn btn-secondary">Back</a>
                    @if($laporan->hasMorePages())
                        <a href="{{ $laporan->nextPageUrl() }}" class="btn btn-primary ms-2">Next</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
