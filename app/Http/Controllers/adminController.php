<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\buku;

class adminController extends Controller
{
    public function index() {
        $admin = Auth::user();
        $buku =  buku::with('stokbuku')->get();
        return view('admin.dashboard', compact('admin','buku'));
    }
}
