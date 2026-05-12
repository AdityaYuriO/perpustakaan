<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\stokbuku;
use App\Models\User;
class buku extends Model
{
    protected $table = 'buku';

    protected $fillable = ([
        'judul_buku',
        'pengarang',
        'penerbit',
        'jenis_buku',
        'tahun_terbit',
    ]);

    public function stokbuku() {
        return $this->hasOne(StokBuku::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

}
