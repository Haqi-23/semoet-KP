<div class="mb-3">
    <label class="form-label">Nama Bahan</label>
    <input type="text" name="nama_bahan" value="{{ old('nama_bahan', isset($bahan) ? $bahan->nama_bahan : '') }}" class="form-control @error('nama_bahan') is-invalid @enderror">
    @error('nama_bahan')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" value="{{ old('stok', isset($bahan) ? $bahan->stok : '') }}" class="form-control @error('stok') is-invalid @enderror">
        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" value="{{ old('satuan', isset($bahan) ? $bahan->satuan : '') }}" class="form-control @error('satuan') is-invalid @enderror">
        @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga Beli</label>
        <input type="number" name="harga_beli" value="{{ old('harga_beli', isset($bahan) ? $bahan->harga_beli : '') }}" class="form-control @error('harga_beli') is-invalid @enderror">
        @error('harga_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" value="{{ old('keterangan', isset($bahan) ? $bahan->keterangan : '') }}" class="form-control @error('keterangan') is-invalid @enderror">
        @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
