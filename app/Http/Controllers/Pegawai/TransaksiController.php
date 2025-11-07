<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request,$next){
            if (!auth()->check()) return redirect()->route('login');
            if (auth()->user()->role !== 'pegawai') abort(403);
            return $next($request);
        });
    }

    public function index()
    {
        $transactions = Transaction::where('user_id', auth()->id())->with('details.menu')->latest()->paginate(15);
        return view('pegawai.transaksi.index', compact('transactions'));
    }

    public function create()
    {
        $menus = Menu::where('stok','>',0)->get();
        return view('pegawai.transaksi.create', compact('menus'));
    }

    public function store(Request $request)
    {
        // request struktur: items => [ ['menu_id'=>..,'qty'=>..], ... ]
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'grand_total' => 0
            ]);

            $grandTotal = 0;
            foreach ($data['items'] as $item) {
                // lock row menu agar stok konsisten
                $menu = Menu::lockForUpdate()->find($item['menu_id']);
                $qty = intval($item['qty']);

                if ($menu->stok < $qty) {
                    DB::rollBack();
                    return back()->withErrors("Stok {$menu->nama} tidak mencukupi (tersisa {$menu->stok}).")->withInput();
                }

                $subtotal = $menu->harga * $qty;
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'menu_id' => $menu->id,
                    'qty' => $qty,
                    'harga' => $menu->harga,
                    'subtotal' => $subtotal
                ]);

                // kurangi stok
                $menu->stok -= $qty;
                $menu->save();

                $grandTotal += $subtotal;
            }

            $transaction->grand_total = $grandTotal;
            $transaction->save();

            DB::commit();
            return redirect()->route('pegawai.transaksi.show', $transaction->id)->with('success','Transaksi berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors('Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $transaction = Transaction::with('details.menu','user')->findOrFail($id);
        if ($transaction->user_id !== auth()->id()) abort(403);
        return view('pegawai.transaksi.show', compact('transaction'));
    }

    // edit/update/destroy bisa ditambah tapi tidak dimasukkan untuk kesederhanaan
}
