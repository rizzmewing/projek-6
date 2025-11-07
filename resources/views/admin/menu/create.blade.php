@extends('layouts.admin')

@section('admin-content')
<h3>Tambah Menu</h3>
<form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label>Kategori</label>
    <select name="kategori_id" class="form-select" required>
      <option value="">-- pilih --</option>
      @foreach($kategoris as $k)
        <option value="{{ $k->id }}">{{ $k->nama }}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label>Nama</label>
    <input name="nama" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control"></textarea>
  </div>
  <div class="mb-3">
    <label>Harga</label>
    <input name="harga" type="number" class="form-control" min="0" required>
  </div>
  <div class="mb-3">
    <label>Stok</label>
    <input name="stok" type="number" class="form-control" min="0" required>
  </div>
  <div class="mb-3">
    <label>Foto</label>
    <input name="foto" type="file" class="form-control">
  </div>
  <button class="btn btn-primary">Simpan</button>
</form>
@endsection
