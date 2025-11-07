@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Pesanan Pelanggan</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Produk Dipesan</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->pelanggan->nama }}</td>
                    <td>{{ $order->pelanggan->email }}</td>
                    <td>{{ $order->pelanggan->no_hp }}</td>
                    <td>{{ $order->pelanggan->alamat }}</td>
                    <td>
                        <ul>
                        @foreach($order->items as $item)
                            <li>{{ $item->product->nama }} x {{ $item->jumlah }} = Rp {{ number_format($item->subtotal,0,',','.') }}</li>
                        @endforeach
                        </ul>
                    </td>
                    <td><b>Rp {{ number_format($order->total,0,',','.') }}</b></td>
                    <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada pesanan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
