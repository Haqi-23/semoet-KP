@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Daftar Menu</h4>
        <a href="{{ route('menus.create') }}" class="btn btn-primary">Tambah Menu</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card p-3">
        <table class="table table-striped">
            <thead><tr><th>No</th><th>Nama</th><th>Kategori</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($menus as $m)
                @php
                    $rowNo = (isset($menus) && method_exists($menus, 'currentPage')) ? (($menus->currentPage()-1) * $menus->perPage()) + $loop->iteration : $loop->iteration;
                @endphp
                <tr>
                    <td>{{ $rowNo }}</td>
                    <td>{{ $m->nama_menu }}</td>
                    <td>{{ $m->kategori?->nama_kategori }}</td>
                    <td>{{ number_format($m->harga_jual,0,',','.') }}</td>
                    <td>{{ $m->stok }}</td>
                                        <td>
                                                <a href="{{ route('menus.edit', $m) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                                <button class="btn btn-sm btn-danger btn-delete-menu" data-action="{{ route('menus.destroy', $m) }}">Hapus</button>
                                        </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $menus->links() }}
    </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center p-4">
                        <p class="mb-4">Apakah anda ingin menghapus menu ini?</p>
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
            document.querySelectorAll('.btn-delete-menu').forEach(function(btn) {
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
