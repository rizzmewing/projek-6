@extends('layouts.pegawai')

@section('pegawai-content')
<h3>Detail Transaksi #{{ $transaction->id }}</h3>
<p>Pegawai: {{ $transaction->user->name }}</p>
<p>Tanggal: {{ $transaction->created_at }}</p>

<table class="table table-bordered">
  <thead><tr><th>Menu</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
  <tbody>
    @foreach($transaction->details as $d)
    <tr>
      <td>{{ $d->menu->nama }}</td>
      <td>{{ $d->qty }}</td>
      <td>{{ number_format($d->harga,0,',','.') }}</td>
      <td>{{ number_format($d->subtotal,0,',','.') }}</td>
    </tr>
    @endforeach
  </tbody>
</table>

<p><strong>Grand Total: Rp {{ number_format($transaction->grand_total,0,',','.') }}</strong></p>
@endsection
