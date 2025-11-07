@extends('layouts.user')

@section('user-content')
<h3>Daftar Menu</h3>

<form class="row g-2 mb-3">
  <div class="col-md-4">
    <input class="form-control" name="q" placeholder="Cari nama..." value="{{ request('q') }}">
  </div>
  <div class="col-md-3">
    <select name="kategori" class="form-select">
      <option value="">-- Semua Kategori --</option>
      @foreach($kategoris as $k)
        <option value="{{ $k->id }}" {{ request('kategori')==$k->id ? 'selected':'' }}>{{ $k->nama }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2">
    <button class="btn btn-primary">Filter</button>
  </div>
</form>

<div class="row">
  @foreach($menus as $m)
  <div class="col-md-3 mb-3">
    <div class="card h-100">
      @if($m->foto)
      <img src="{{ asset('storage/'.$m->foto) }}" class="card-img-top" style="height:150px;object-fit:cover">
      @endif
      <div class="card-body">
        <h6 class="card-title">{{ $m->nama }}</h6>
        <p class="card-text">Rp {{ number_format($m->harga,0,',','.') }}</p>
        <a href="{{ route('user.menu.show', $m->id) }}" class="btn btn-sm btn-primary">Detail</a>
      </div>
    </div>
  </div>
  @endforeach
</div>

{{ $menus->links() }}
@endsection
