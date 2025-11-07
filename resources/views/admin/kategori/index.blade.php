@extends('layouts.admin')

@section('admin-content')
<h3>Kasir & Kategori</h3>

{{-- Tabs Navigasi --}}
<ul class="nav nav-tabs mb-3" id="kasirKategoriTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="menu-tab" data-bs-toggle="tab" data-bs-target="#menu" type="button" role="tab">
      Daftar Menu
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="kategori-tab" data-bs-toggle="tab" data-bs-target="#kategori" type="button" role="tab">
      Kategori
    </button>
  </li>
</ul>

{{-- Isi Tab --}}
<div class="tab-content" id="kasirKategoriContent">

  {{-- Tab Menu --}}
  <div class="tab-pane fade show active" id="menu" role="tabpanel">
    <h4>Kasir - Daftar Menu</h4>
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#tambahMenuModal">
      + Tambah Menu
    </button>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>No</th>
          <th>Kategori</th>
          <th>Nama</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Foto</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($menus as $i => $m)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $m->kategori->nama }}</td>
            <td>{{ $m->nama }}</td>
            <td>Rp {{ number_format($m->harga,0,',','.') }}</td>
            <td>{{ $m->stok }}</td>
            <td>
              @if($m->foto)
                <img src="{{ asset('storage/'.$m->foto) }}" width="60">
              @endif
            </td>
            <td>
              <a href="{{ route('admin.menu.edit',$m->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('admin.menu.destroy',$m->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  {{-- Tab Kategori --}}
  <div class="tab-pane fade" id="kategori" role="tabpanel">
    <h4>Kategori</h4>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-sm btn-primary mb-2">Tambah Kategori</a>

    <table class="table table-bordered">
      <thead>
        <tr><th>#</th><th>Nama</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($kategoris as $k)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $k->nama }}</td>
          <td>
            <a href="{{ route('admin.kategori.edit', $k->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <form method="POST" action="{{ route('admin.kategori.destroy', $k->id) }}" class="d-inline" onsubmit="return confirm('Hapus?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    {{ $kategoris->links() }}
  </div>
</div>


{{-- Modal Tambah Menu --}}
<div class="modal fade" id="tambahMenuModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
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
      </div>
    </div>
  </div>
</div>
@endsection
