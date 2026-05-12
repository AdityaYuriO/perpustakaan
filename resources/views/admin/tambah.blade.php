<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('tambah.buku') }}" method="post">
        @csrf
        <input type="text" placeholder="judul buku" name="judul_buku"> <br>
        <input type="text" placeholder="pengarang" name="pengarang"> <br>
        <input type="text" placeholder="penerbit" name="penerbit"> <br>
        <select name="jenis_buku" id="">
            <option value="fiksi">Fiksi</option>
            <option value="non-fiksi">Non Fiksi</option>
        </select>
        <input type="date" name="tahun_terbit" id=""> <br>
        <input type="number" name="jumlah_stok" id="">
        <button type="submit">Tambah Buku</button>

    </form>
</body>
</html>
