<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\User;

class LaporanController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request,$next){
            if (!auth()->check()) return redirect()->route('login');
            if (auth()->user()->role !== 'admin') abort(403);
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = Transaction::with('user','details.menu')->latest();

        if ($request->filled('pegawai_id')) {
            $query->where('user_id', $request->pegawai_id);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        $transactions = $query->paginate(20);
        $pegawais = User::where('role','pegawai')->get();

        return view('admin.laporan.index', compact('transactions','pegawais'));
    }

    // export sederhana: render view yang bisa di-print / save-as-pdf dari browser
    public function export(Request $request)
    {
        $query = Transaction::with('user','details.menu')->latest();

        if ($request->filled('pegawai_id')) {
            $query->where('user_id', $request->pegawai_id);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        $transactions = $query->get();

        // kita kembalikan view khusus yang sudah diformat untuk printing
        return view('admin.laporan.export', compact('transactions'));
    }
}
