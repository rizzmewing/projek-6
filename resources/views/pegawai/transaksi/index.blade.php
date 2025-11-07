@extends('layouts.pegawai')

@section('pegawai-content')
<h3>History Transaksi</h3>

<table class="table table-bordered">
  <thead><tr><th>#</th><th>Tanggal</th><th>Grand Total</th><th>Aksi</th></tr></thead>
  <tbody>
    @foreach($transactions as $t)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
      <td>{{ number_format($t->grand_total,0,',','.') }}</td>
      <td><a href="{{ route('pegawai.transaksi.show', $t->id) }}" class="btn btn-sm btn-info">Detail</a></td>
    </tr>
    @endforeach
  </tbody>
</table>

{{ $transactions->links() }}
@endsection
