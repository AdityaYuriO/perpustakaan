<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>detail Buku</title>
</head>
<body>
    <h1>Detail Buku</h1>
    <h2>{{ $buku->judul_buku }}</h2>
    <p>{{ $buku->pengarang }}</p>
    <p>{{ $buku->penerbit }}</p>
    <p>{{ $buku->jenis_buku }}</p>
    <p>{{ $buku->tahun_terbit }}</p>
    <p>{{ $stok->jumlah_stok }}</p>
</body>
</html>
