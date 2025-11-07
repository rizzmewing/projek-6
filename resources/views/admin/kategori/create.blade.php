@extends('layouts.admin')

@section('admin-content')
<h3>Tambah Kategori</h3>

<form method="POST" action="{{ route('admin.kategori.store') }}">
  @csrf
  <div class="mb-3">
    <label>Nama</label>
    <input name="nama" class="form-control" value="{{ old('nama') }}" required>
  </div>
  <button class="btn btn-primary">Simpan</button>
</form>
@endsection
