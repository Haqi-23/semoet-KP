@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Bahan Baku</h4>
        <a href="{{ route('bahans.create') }}" class="btn btn-primary">Tambah Bahan</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card p-3">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Bahan</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Harga Beli</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bahans as $bahan)
                    <tr>
                        <td>{{ $bahan->id }}</td>
                        <td>{{ $bahan->nama_bahan }}</td>
                        <td>{{ $bahan->stok }}</td>
                        <td>{{ $bahan->satuan }}</td>
                        <td>{{ $bahan->harga_beli ? number_format($bahan->harga_beli, 0, ',', '.') : '-' }}</td>
                        <td>{{ $bahan->keterangan }}</td>
                        <td>
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#masukModal{{ $bahan->id }}">Masuk</button>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#keluarModal{{ $bahan->id }}">Keluar</button>
                            <a href="{{ route('bahans.edit', $bahan) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <button class="btn btn-sm btn-danger btn-delete-item" data-action="{{ route('bahans.destroy', $bahan) }}">Hapus</button>
                        </td>
                    </tr>

                    <!-- Modal Masuk -->
                    <div class="modal fade" id="masukModal{{ $bahan->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Bahan Masuk - {{ $bahan->nama_bahan }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('bahans.masuk', $bahan) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Jumlah Bahan Masuk</label>
                                            <input type="number" name="qty" step="0.01" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Harga Beli</label>
                                            <input type="number" name="harga" step="0.01" class="form-control" placeholder="Masukkan harga pembelian">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Simpan Masuk</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Keluar -->
                    <div class="modal fade" id="keluarModal{{ $bahan->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Bahan Keluar - {{ $bahan->nama_bahan }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('bahans.keluar', $bahan) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <p><strong>Stok Tersedia:</strong> {{ $bahan->stok }} {{ $bahan->satuan }}</p>
                                        <div class="mb-3">
                                            <label class="form-label">Jumlah Keluar</label>
                                            <input type="number" name="qty" step="0.01" max="{{ $bahan->stok }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning">Simpan Keluar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data bahan baku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center p-4">
                        <p class="mb-4">Apakah anda ingin menghapus bahan ini?</p>
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2">Ya</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            var deleteModalEl = document.getElementById('deleteModal');
            var deleteModal = new bootstrap.Modal(deleteModalEl);
            document.querySelectorAll('.btn-delete-item').forEach(function(btn) {
                btn.addEventListener('click', function(e){
                    e.preventDefault();
                    var action = this.getAttribute('data-action');
                    var form = document.getElementById('deleteForm');
                    form.action = action;
                    deleteModal.show();
                });
            });
        });
        </script>
</div>
@endsection
