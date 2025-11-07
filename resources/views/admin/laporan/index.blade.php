@extends('layouts.admin')

@section('admin-content')
<h3>Laporan Transaksi</h3>

<form class="row g-2 mb-3">
  <div class="col-md-3">
    <select class="form-select" name="pegawai_id">
      <option value="">-- Semua Pegawai --</option>
      @foreach($pegawais as $p)
        <option value="{{ $p->id }}" {{ request('pegawai_id')==$p->id ? 'selected':'' }}>{{ $p->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <input type="date" name="from" class="form-control" value="{{ request('from') }}">
  </div>
  <div class="col-md-3">
    <input type="date" name="to" class="form-control" value="{{ request('to') }}">
  </div>
  <div class="col-md-3">
    <button class="btn btn-primary">Filter</button>
    <a href="{{ route('admin.laporan.export', request()->all()) }}" target="_blank" class="btn btn-secondary">Export / Print</a>
  </div>
</form>

<table class="table table-sm table-bordered">
  <thead><tr><th>Tanggal</th><th>Pegawai</th><th>Item</th><th>Qty</th><th>Subtotal</th></tr></thead>
  <tbody>
    @foreach($transactions as $t)
      @foreach($t->details as $d)
        <tr>
          <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
          <td>{{ $t->user->name }}</td>
          <td>{{ $d->menu->nama }}</td>
          <td>{{ $d->qty }}</td>
          <td>{{ number_format($d->subtotal,0,',','.') }}</td>
        </tr>
      @endforeach
    @endforeach
  </tbody>
</table>

{{ $transactions->links() }}
@endsection
