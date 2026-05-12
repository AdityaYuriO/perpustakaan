<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman USer</title>
</head>
<body>
    <h1>Halo Selamat Datang {{ $user->name }}</h1>
    <h3>Buku yang kamu pinjam</h3>
    <table border="1" cellspacing='0' cellpadding='10'>
        <tr>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>jenis_buku</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>\
        @foreach ( $buku as $bk )
        <tr>
            <td>{{ $bk->judul_buku }}</td>
            <td>{{ $bk->pengarang }}</td>
            <td>{{ $bk->jenis_buku }}</td>
            <td>{{ $bk->stokbuku->jumlah_stok }}</td>
            <td>
                <a href="{{ route('user.detail',$bk->id) }}">Detail</a>
            </td>
        @endforeach
        </tr>
    </table>
</body>
</html>
