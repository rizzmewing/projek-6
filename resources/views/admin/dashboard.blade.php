@extends('layouts.admin')

@section('admin-content')
<h3 class="mb-4">📊 Dashboard</h3>

<!-- Ringkasan Data -->
<div class="row text-center mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Kategori</h6>
            <h4>{{ $jumlahKategori ?? 0 }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Produk</h6>
            <h4>{{ $jumlahMenu ?? 0 }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total User</h6>
            <h4>{{ $jumlahUser ?? 0 }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Transaksi</h6>
            <h4>{{ $jumlahTransaksi ?? 0 }}</h4>
        </div>
    </div>
</div>

<!-- Grafik & Produk Terlaris -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Grafik Penjualan Minggu Ini</h6>
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Produk Terlaris</h6>
                <ul class="list-group">
                    @forelse($produkTerlaris ?? [] as $produk)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $produk->nama }}
                            <span>{{ $produk->jumlah_terjual }}x</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada data</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Terbaru -->
<div class="card shadow-sm">
    <div class="card-body">
        <h6>Transaksi Terbaru</h6>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru ?? [] as $index => $trx)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $trx->user->name ?? '-' }}</td>
                        <td>{{ $trx->produk->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($trx->total,0,',','.') }}</td>
                        <td>{{ $trx->metode ?? '-' }}</td>
                        <td>{{ $trx->created_at->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada transaksi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        datasets: [{
          label: 'Penjualan (Rp)',
          data: [500000, 700000, 650000, 800000, 1250000, 1100000, 900000], // contoh data
          borderColor: 'rgba(75, 192, 192, 1)',
          tension: 0.3
        }]
      }
    });
</script>
@endpush
