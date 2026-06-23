@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Riwayat Transaksi</h4>
    <div class="card p-4">
        <table class="table table-hover">
            <thead>
                <tr><th>No</th><th>Tanggal</th><th>Total</th><th>Item</th></tr>
            </thead>
            <tbody>
                @foreach($riwayat as $penjualan)
                    <tr data-id="{{ $penjualan->id }}" style="cursor: pointer;">
                        <td>{{ ($riwayat->currentPage() - 1) * $riwayat->perPage() + $loop->iteration }}</td>
                        <td>{{ $penjualan->tanggal }}</td>
                        <td>Rp {{ number_format($penjualan->total,0,',','.') }}</td>
                        <td>{{ $penjualan->detail->count() }} item</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-end mt-3">
            @if($riwayat->onFirstPage())
                @if($riwayat->hasMorePages())
                    <a href="{{ $riwayat->nextPageUrl() }}" class="btn btn-primary">Next</a>
                @endif
            @else
                <div>
                    <a href="{{ $riwayat->previousPageUrl() }}" class="btn btn-secondary">Back</a>
                    @if($riwayat->hasMorePages())
                        <a href="{{ $riwayat->nextPageUrl() }}" class="btn btn-primary ms-2">Next</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal untuk menampilkan detail struk -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Struk Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="receiptContent">
          <!-- Isi akan diisi oleh JS -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

@section('scripts')
<script>
    // Simpan data transaksi dari server untuk halaman ini
    window.riwayatData = {};
    @php
        $__riwayat_data = [];
        foreach($riwayat as $p) {
            $__details = [];
            foreach($p->detail as $d) {
                $__details[] = [
                    'menu' => $d->menu?->nama_menu ?? '(hapus)',
                    'qty' => (float) $d->qty,
                    'harga' => (float) $d->harga,
                    'subtotal' => (float) $d->subtotal,
                ];
            }
            $__riwayat_data[$p->id] = [
                'id' => $p->id,
                'tanggal' => $p->tanggal,
                'total' => $p->total,
                'metode' => $p->metode_pembayaran ?? '',
                'details' => $__details,
            ];
        }
    @endphp
    window.riwayatData = {!! json_encode($__riwayat_data) !!};

    document.addEventListener('DOMContentLoaded', function(){
        const table = document.querySelector('.table.table-hover tbody');
        if (!table) return;
        table.querySelectorAll('tr[data-id]').forEach(tr => {
            tr.addEventListener('click', () => {
                const id = tr.getAttribute('data-id');
                const data = window.riwayatData[id];
                if (!data) return;
                // Build receipt HTML
                let html = `<p><strong>ID:</strong> ${data.id} &nbsp; <strong>Tanggal:</strong> ${data.tanggal}</p>`;
                html += '<table class="table table-sm"><thead><tr><th>Menu</th><th class="text-end">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead><tbody>';
                let sum = 0;
                data.details.forEach(it => {
                    const harga = Number(it.harga);
                    const subtotal = Number(it.subtotal);
                    sum += subtotal;
                    html += `<tr><td>${it.menu}</td><td class="text-end">${it.qty}</td><td class="text-end">Rp ${formatRp(harga)}</td><td class="text-end">Rp ${formatRp(subtotal)}</td></tr>`;
                });
                html += `</tbody></table>`;
                html += `<div class="d-flex justify-content-end"><div style="min-width:200px;"><div class="d-flex justify-content-between"><span>Subtotal</span><strong>Rp ${formatRp(sum)}</strong></div><div class="d-flex justify-content-between"><span>Total</span><strong>Rp ${formatRp(Number(data.total))}</strong></div></div></div>`;

                document.getElementById('receiptContent').innerHTML = html;
                // show modal using bootstrap
                const modalEl = document.getElementById('receiptModal');
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            });
        });
    });

    function formatRp(n){
        return Number(n).toLocaleString('id-ID', {maximumFractionDigits:0});
    }
</script>
@endsection
@endsection
