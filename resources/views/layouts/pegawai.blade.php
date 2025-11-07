@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-3">
    <div class="list-group">
      <a href="{{ route('pegawai.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a>
      <a href="{{ route('pegawai.transaksi.index') }}" class="list-group-item list-group-item-action">History Transaksi</a>
      <a href="{{ route('pegawai.transaksi.create') }}" class="list-group-item list-group-item-action">Buat Transaksi</a>
    </div>
  </div>
  <div class="col-md-9">
    @yield('pegawai-content')
  </div>
</div>
@endsection
