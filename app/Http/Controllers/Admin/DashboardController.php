<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\User;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function __construct()
    {
        // pastikan user login dan role admin
        $this->middleware(function ($request, $next) {
            if (!auth()->check()) return redirect()->route('login');
            if (auth()->user()->role !== 'admin') abort(403);
            return $next($request);
        });
    }

    public function index()
    {
        // ringkasan sederhana untuk dashboard admin
        $jumlahKategori = Kategori::count();
        $jumlahMenu = Menu::count();
        $jumlahPegawai = User::where('role','pegawai')->count();
        $totalTransaksi = Transaction::count();

        return view('admin.dashboard', compact('jumlahKategori','jumlahMenu','jumlahPegawai','totalTransaksi'));
    }
}
