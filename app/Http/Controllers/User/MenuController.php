<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Kategori;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request,$next){
            if (!auth()->check()) return redirect()->route('login');
            if (auth()->user()->role !== 'user') abort(403);
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = Menu::with('kategori')->where('stok','>',0);

        if ($request->filled('q')) {
            $query->where('nama','like','%'.$request->q.'%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $menus = $query->paginate(12);
        $kategoris = Kategori::all();

        return view('user.menu.index', compact('menus','kategoris'));
    }

    public function show($id)
    {
        $menu = Menu::with('kategori')->findOrFail($id);
        return view('user.menu.show', compact('menu'));
    }
}
