<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\buku;
class stokbuku extends Model
{
    protected $table = 'stokbuku';

    protected $fillable = ([
        'buku_id',
        'jumlah_stok',
    ]);

    public function buku() {
        return $this->belongsTo(buku::class);
    }
}
