<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class loginController extends Controller
{
    public function index() {
        return view('Auth.login');
    }

public function login(Request $request)
{
    $request->validate([
        'email' => 'required',
        'password' => 'required',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {

        $user = Auth::user();
        $role = $user->role->nama_role ;

        if ($role == 'user') {
            return redirect()->route('user.dashboard')
                ->with('success', 'kamu berhasil login ke halaman dashboard user');
        }

        if ($role == 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'kamu berhasil login ke halaman dashboard admin');
        }

        Auth::logout();

        return back()->with('failed', 'kamu tidak punya hak akses');
    }

    return back()->with('failed', 'Email atau password salah');
}
}
