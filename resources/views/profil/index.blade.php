@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1">Profil Toko</h4>
            <p class="text-muted mb-0">Lengkapi informasi toko yang ditampilkan pada nota dan header aplikasi.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card p-4 shadow-sm">
                <h5 class="mb-3">Detail Toko</h5>
                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Toko</label>
                        <input type="text" name="nama_toko" class="form-control @error('nama_toko') is-invalid @enderror" value="{{ old('nama_toko', $profile->nama_toko) }}" required>
                        @error('nama_toko')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat', $profile->alamat) }}">
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $profile->telepon) }}">
                            @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profile->email) }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Operasional</label>
                        <input type="text" name="jam_operasional" class="form-control @error('jam_operasional') is-invalid @enderror" value="{{ old('jam_operasional', $profile->jam_operasional) }}" placeholder="Contoh: 08:00 - 22:00">
                        @error('jam_operasional')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', $profile->deskripsi) }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Teks Ucapan Terima Kasih</label>
                        <input type="text" name="footer_terima_kasih" class="form-control @error('footer_terima_kasih') is-invalid @enderror" value="{{ old('footer_terima_kasih', $profile->footer_terima_kasih) }}">
                        @error('footer_terima_kasih')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Daftar Rekening Transfer</label>
                        <textarea name="rekening_bank" class="form-control @error('rekening_bank') is-invalid @enderror" rows="4" placeholder="Satu baris untuk setiap rekening, misal: BCA - 1234567890">{{ old('rekening_bank', $profile->rekening_bank) }}</textarea>
                        <div class="form-text">Masukkan beberapa rekening bila perlu, masing-masing di baris baru.</div>
                        @error('rekening_bank')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card p-4 shadow-sm">
                <h5 class="mb-3">Ringkasan Informasi</h5>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Nama Toko</dt><dd class="col-sm-8">{{ $profile->nama_toko }}</dd>
                    <dt class="col-sm-4 text-muted">Alamat</dt><dd class="col-sm-8">{{ $profile->alamat ?? '-' }}</dd>
                    <dt class="col-sm-4 text-muted">Telepon</dt><dd class="col-sm-8">{{ $profile->telepon ?? '-' }}</dd>
                    <dt class="col-sm-4 text-muted">Email</dt><dd class="col-sm-8">{{ $profile->email ?? '-' }}</dd>
                    <dt class="col-sm-4 text-muted">Jam Operasional</dt><dd class="col-sm-8">{{ $profile->jam_operasional ?? '-' }}</dd>
                    <dt class="col-sm-4 text-muted">Deskripsi</dt><dd class="col-sm-8">{{ $profile->deskripsi ?? '-' }}</dd>
                    <dt class="col-sm-4 text-muted">Footer Nota</dt><dd class="col-sm-8">{{ $profile->footer_terima_kasih ?? '-' }}</dd>
                    <dt class="col-sm-4 text-muted">Rekening Transfer</dt><dd class="col-sm-8">{!! nl2br(e($profile->rekening_bank ?? '-')) !!}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
