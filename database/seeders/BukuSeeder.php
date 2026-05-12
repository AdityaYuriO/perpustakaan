<?php

namespace Database\Seeders;
use App\Models\buku;
use App\Models\StokBuku;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buku = buku::create([
            'judul_buku' => 'madilog',
            'pengarang' => 'Tan Malaka',
            'penerbit' => 'CV jason',
            'jenis_buku' => 'non-fiksi',
            'tahun_terbit' => '2009',
        ]);

        stokbuku::create([
            'buku_id' => $buku->id,
            'jumlah_stok' => '12',
        ]);


        $bukuu = buku::create([
            'judul_buku' => 'kancil yang bijak',
            'pengarang' => 'Jerome pollin',
            'penerbit' => 'CV JASON',
            'jenis_buku' => 'fiksi',
            'tahun_terbit' => '1002',
        ]);

        stokbuku::create([
            'buku_id' => $bukuu->id,
            'jumlah_stok' => '1',
        ]);
    }
    };
