<!-- resources/views/landing.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan KSB</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#ece8f5;
        }

        /* NAVBAR */

        .navbar{
            height:70px;
            background:#7b2cf5;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 40px;
            color:white;
        }

        .nav-left{
            display:flex;
            align-items:center;
            gap:15px;
        }

        /* LOGO */

        .logo{
            width:40px;
            height:52px;
            overflow:hidden;
            background:white;

            clip-path:polygon(
                0% 0%,
                100% 0%,
                100% 78%,
                75% 95%,
                50% 100%,
                25% 95%,
                0% 78%
            );

            border:2px solid white;
        }

        .logo img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .title{
            font-size:20px;
            font-weight:bold;
        }

        /* BUTTON */

        .login-btn{
            background:white;
            color:#7b2cf5;
            text-decoration:none;
            padding:10px 24px;
            border-radius:8px;
            font-weight:bold;
        }

        .login-btn:hover{
            background:#ece8f5;
        }

        /* HERO */

        .hero{
            min-height:85vh;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:30px;
        }

        .hero h1{
            font-size:55px;
            color:#5f1ed6;
            margin-bottom:20px;
        }

        .hero p{
            width:700px;
            max-width:100%;
            font-size:20px;
            line-height:35px;
            color:#444;
            margin-bottom:35px;
        }

        .hero-btn{
            background:#7b2cf5;
            color:white;
            text-decoration:none;
            padding:15px 35px;
            border-radius:10px;
            font-size:18px;
            font-weight:bold;
        }

        .hero-btn:hover{
            background:#5f1ed6;
        }

        /* FITUR */

        .fitur{
            margin-top:60px;
            display:flex;
            gap:20px;
            flex-wrap:wrap;
            justify-content:center;
        }

        .card{
            width:220px;
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .card h3{
            color:#5f1ed6;
            margin-bottom:10px;
        }

        .card p{
            font-size:15px;
            line-height:24px;
            color:#555;
        }

        /* FOOTER */

        .footer{
            height:45px;
            background:#7b2cf5;
            color:white;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:14px;
        }

    </style>

</head>
<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="nav-left">

            <div class="logo">
                <img src="{{ asset('image/KSB.png') }}" alt="Logo">
            </div>

            <div class="title">
                PERPUSTAKAAN KSB
            </div>

        </div>

        <a href="/auth/login" class="login-btn">
            Login
        </a>

    </div>

    <!-- HERO -->

    <div class="hero">

        <h1>
            Sistem Informasi Perpustakaan
        </h1>

        <p>
            Kelola data buku, anggota, peminjaman,
            pengembalian, dan laporan perpustakaan
            dengan lebih cepat dan modern.
        </p>

        <a href="/auth/login" class="hero-btn">
            Masuk Sistem
        </a>

        <!-- FITUR -->

        <div class="fitur">

            <div class="card">
                <h3>📚 Buku</h3>

                <p>
                    Mengelola data buku perpustakaan.
                </p>
            </div>

            <div class="card">
                <h3>👨‍🎓 Anggota</h3>

                <p>
                    Data anggota pelajar dan non pelajar.
                </p>
            </div>

            <div class="card">
                <h3>📝 Peminjaman</h3>

                <p>
                    Transaksi peminjaman buku.
                </p>
            </div>

            <div class="card">
                <h3>📊 Laporan</h3>

                <p>
                    Menampilkan laporan perpustakaan.
                </p>
            </div>

        </div>

    </div>

    <!-- FOOTER -->

    <div class="footer">
        © 2026 Perpustakaan Kabupaten Sumbawa Barat
    </div>

</body>
</html>