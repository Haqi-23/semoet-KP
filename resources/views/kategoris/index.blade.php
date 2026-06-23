@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Daftar Kategori</h4>
        <a href="{{ route('kategoris.create') }}" class="btn btn-primary">Tambah Kategori</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card p-3">
        <table class="table table-striped">
            <thead><tr><th>No</th><th>Nama Kategori</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($kategoris as $k)
                @php
                    $rowNo = (isset($kategoris) && method_exists($kategoris, 'currentPage')) ? (($kategoris->currentPage()-1) * $kategoris->perPage()) + $loop->iteration : $loop->iteration;
                @endphp
                <tr>
                    <td>{{ $rowNo }}</td>
                    <td>{{ $k->nama_kategori }}</td>
                    <td>
                                                <a href="{{ route('kategoris.edit', $k) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                                <button class="btn btn-sm btn-danger btn-delete-item" data-action="{{ route('kategoris.destroy', $k) }}">Hapus</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $kategoris->links() }}
    </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center p-4">
                        <p class="mb-4">Apakah anda ingin menghapus kategori ini?</p>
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
