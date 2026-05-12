<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Ruang Kerja</title>
    <!-- Google Fonts: Inter + Playfair Display -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>kolektif.</h1>
            <p>ruang akses • eksklusif</p>
        </div>
        <div class="login-body">
            <form action="{{ route('proses.login') }}" method="post">
                @csrf
                <div class="input-group">
                    <i class="far fa-envelope"></i>
                    <input type="email" placeholder="email kerja / pribadi" name="email" required autofocus>
                </div>
                <div class="input-group">
                    <i class="fas fa-key"></i>
                    <input type="password" placeholder="kata sandi" name="password" required>
                </div>
                <button type="submit" class="btn-login">
                    <span>MASUK</span> <i class="fas fa-arrow-right"></i>
                </button>
                <div class="additional-links">
                    <a href="#"><i class="far fa-circle-question"></i> Lupa akses?</a>
                    <a href="#"><i class="fas fa-plus-circle"></i> Undang anggota</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
