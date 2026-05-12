<?php

namespace App\Http\Controllers;
use App\Models\buku;
use Illuminate\Http\Request;
use App\Models\stokbuku;

class bukuController extends Controller
{
    public function detail(String $id) {
        $buku = buku::FindOrFail($id);
        $stok = $buku->stokbuku;
        return view('user.detail', compact('buku','stok'));
    }

    public function create() {
        return view('admin.tambah');
    }

    public function store(Request $request) {
        $request->validate([
            'judul_buku' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'jenis_buku' => 'required',
            'tahun_terbit' => 'required',
            'jumlah_stok' => 'required',
        ]);

        $buku = buku::create([
            'judul_buku' => $request->judul_buku,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'jenis_buku' => $request->jenis_buku,
            'tahun_terbit' => $request->tahun_terbit,
        ]);

        stokbuku::create([
            'buku_id' => $buku->id,
            'jumlah_stok' => $request->jumlah_stok,
        ]);

        return redirect()->route('admin.dashboard')->with('success','Buku Berhasil di Tambah');
    }

    public function edit(String $id) {
        $buku = buku::FindOrFail($id);
        $stok = $buku->stokbuku;
        return view('admin.edit', compact('buku','stok'));
    }

    public function update(Request $request, String $id) {
        $request->validate([
            'judul_buku' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'jenis_buku' => 'required',
            'tahun_terbit' => 'required',
            'jumlah_stok' => 'required',
        ]);

        $buku = buku::FindOrFail($id);
        $buku->update([
            'judul_buku' => $request->judul_buku,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'jenis_buku' => $request->jenis_buku,
            'tahun_terbit' => $request->tahun_terbit,
        ]);

        $stok = stokbuku::where('buku_id', $id)->first();
        $stok->update([
            'jumlah_stok' => $request->jumlah_stok
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'buku berhasil di ubah');
    }
}
