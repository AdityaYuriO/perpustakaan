<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Buku</title>
</head>
<body>
    <h1>Edit Buku</h1>
    <form action="{{ route('ubah.buku',$buku->id) }}" method="post">
        @csrf
        @method('put')
        <input type="text" placeholder="judul buku" name="judul_buku" value="{{ $buku->judul_buku }}"><br>
        <input type="text" placeholder="pengarang" name="pengarang" value="{{ $buku->pengarang }}"> <br>
        <input type="text" placeholder="penerbit" name="penerbit" {{ $buku->penerbit }}> <br>
        <input type="date" name="tahun_terbit" id="" value="{{ $buku->tahun_terbit }}"> <br>
        <select name="jenis_buku" id="">
            @if ($buku->jenis_buku == 'fiksi')
                <option value="fiksi">Fiksi</option>
                <option value="non-fiksi">Non-Fiksi</option>
            @else
                <option value="non-fiksi">Non-Fiksi</option>
                <option value="fiksi">Fiksi</option>
            @endif
        </select>
        <br>
        <input type="number" name="jumlah_stok" id="" value="{{ $stok->jumlah_stok }}">
        <button type="submit">Tambah Buku</button>
    </form>
</body>
</html>
