<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class DashboardController extends Controller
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
        // ringkasan sederhana: jumlah transaksi pegawai saat ini
        $count = Transaction::where('user_id', auth()->id())->count();
        return view('pegawai.dashboard', compact('count'));
    }
}
