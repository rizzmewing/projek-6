<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function form()
    {
        $products = Product::all();
        return view('pelanggan.checkout', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'nullable|email',
            'no_hp'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.jumlah' => 'required|integer|min:1'
        ]);

        // Simpan pelanggan
        $pelanggan = Pelanggan::create($request->only(['nama','email','no_hp','alamat']));

        // Buat order
        $order = Order::create([
            'pelanggan_id' => $pelanggan->id,
            'total' => 0
        ]);

        $total = 0;

        foreach ($request->products as $item) {
            $product = Product::find($item['id']);

            // ✅ Cek stok dulu
            if ($product->stok < $item['jumlah']) {
                return back()->with('error', "Stok {$product->nama} tidak mencukupi (tersisa {$product->stok})");
            }

            $subtotal = $product->harga * $item['jumlah'];

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'jumlah' => $item['jumlah'],
                'harga' => $product->harga,
                'subtotal' => $subtotal
            ]);

            // ✅ Kurangi stok produk
            $product->decrement('stok', $item['jumlah']);

            $total += $subtotal;
        }

        // Update total order
        $order->update(['total' => $total]);

        return redirect()->route('checkout.form')->with('success','Checkout berhasil, pesanan Anda tercatat!');
    }

    public function adminIndex()
    {
        $orders = Order::with('pelanggan','items.product')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }
}
