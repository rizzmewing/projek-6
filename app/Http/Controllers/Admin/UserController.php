<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request,$next){
            if (!auth()->check()) return redirect()->route('login');
            if (auth()->user()->role !== 'admin') abort(403);
            return $next($request);
        });
    }

    public function index()
    {
        $users = User::paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'required|in:user,pegawai,admin'
        ]);
        $user->update(['role' => $data['role']]);
        return redirect()->route('admin.users.index')->with('success','Role user diupdate.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success','User dihapus.');
    }
}
