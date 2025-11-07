<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan</title>
  <style>
    body { font-family: sans-serif; font-size:12px; }
    table { width:100%; border-collapse: collapse; }
    th, td { border: 1px solid #000; padding:4px; }
  </style>
</head>
<body>
  <h3>Laporan Transaksi</h3>
  <table>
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
</body>
</html>
