@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
            <div>
                <h2 class="mb-1" style="font-size:1.7rem; font-weight:700;">Dashboard</h2>
                <p class="text-muted mb-0">Ringkasan informasi penjualan dan stok toko.</p>
            </div>
            <div class="text-muted small" style="white-space: nowrap;">{{ \Carbon\Carbon::now()->format('d F Y') }}</div>
        </div>
    </div>

    <div class="dashboard-grid mb-3">
        <div class="card metric blue p-3">
            <div class="small">Total Penjualan Hari Ini</div>
            <div class="value">Rp {{ number_format($totalPenjualan,0,',','.') }}</div>
        </div>
        <div class="card metric green p-3">
            <div class="small">Transaksi Hari Ini</div>
            <div class="value">{{ $transaksi }}</div>
        </div>
        <div class="card metric orange p-3">
            <div class="small">Produk Terjual</div>
            <div class="value">{{ $produkTerjual }}</div>
        </div>
        <div class="card metric red p-3">
            <div class="small">Stok Menipis</div>
            <div class="value">{{ $stokMenipis }}</div>
        </div>
    </div>

    <div class="dashboard-row">
        <div class="dashboard-card card p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="mb-1">Grafik Penjualan 7 Hari Terakhir</h5>
                    <p class="text-muted mb-0" style="font-size:.92rem;">Lihat performa penjualan dalam satu minggu terakhir.</p>
                </div>
            </div>
            <canvas id="chart"></canvas>
        </div>
        <div class="dashboard-card card p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="mb-1">Produk Terlaris Hari Ini</h5>
                    <p class="text-muted mb-0" style="font-size:.92rem;">Top 5 menu paling banyak dibeli.</p>
                </div>
            </div>
            <div class="dashboard-list">
                @foreach ($topProducts as $product)
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom" style="border-color: rgba(15,23,42,.06);">
                        <span>{{ $product['name'] }}</span>
                        <strong>{{ $product['count'] }} pcs</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            label: 'Penjualan 7 Hari',
            data: {!! json_encode($data) !!},
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79,70,229,0.1)'
        }]
    }
});
</script>
@endsection
