@extends('layouts.user')

@section('user-content')
<div class="row">
  <div class="col-md-6">
    @if($menu->foto)
      <img src="{{ asset('storage/'.$menu->foto) }}" class="img-fluid">
    @endif
  </div>
  <div class="col-md-6">
    <h3>{{ $menu->nama }}</h3>
    <p>Kategori: {{ $menu->kategori->nama ?? '-' }}</p>
    <p>Harga: Rp {{ number_format($menu->harga,0,',','.') }}</p>
    <p>Stok: {{ $menu->stok }}</p>
    <p>{{ $menu->deskripsi }}</p>
  </div>
</div>
@endsection
