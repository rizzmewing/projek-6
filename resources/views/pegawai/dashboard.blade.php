@extends('layouts.pegawai')

@section('pegawai-content')
<h3>Dashboard Pegawai</h3>
<p>Jumlah transaksi: {{ $count }}</p>
<a href="{{ route('pegawai.transaksi.create') }}" class="btn btn-primary">Buat Transaksi Baru</a>
@endsection
