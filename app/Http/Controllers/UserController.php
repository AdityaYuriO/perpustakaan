<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\buku;
use App\Models\stokbuku;

class UserController extends Controller
{
    public function index() {
        $user = Auth::user();
        $buku =  buku::with('stokbuku')->get();
        return view('User.dahsboard', compact('user','buku'));
    }

}
