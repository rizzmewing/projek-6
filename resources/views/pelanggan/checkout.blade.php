@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Form Checkout</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama *</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>

        <h4>Pilih Produk</h4>
        @foreach($products as $product)
            <div class="mb-2">
                <input type="checkbox" name="products[{{ $loop->index }}][id]" value="{{ $product->id }}">
                {{ $product->nama }} - Rp {{ number_format($product->harga,0,',','.') }}
                <input type="number" name="products[{{ $loop->index }}][jumlah]" min="1" value="1" style="width:70px;">
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary mt-3">Checkout</button>
    </form>
</div>
@endsection
