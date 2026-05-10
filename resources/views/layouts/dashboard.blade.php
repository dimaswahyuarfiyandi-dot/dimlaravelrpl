<!-- resources/views/dashboard.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>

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

        /* HEADER */

        .header{
            background:#7b2cf5;
            color:white;
            height:60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 15px;
        }

.header-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.logo{
    width:38px;
    height:50px;
    overflow:hidden;
    flex-shrink:0;
    background:white;

    /* bentuk perisai */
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
    font-size:18px;
    font-weight:bold;
    letter-spacing:0.5px;
}

        .close-btn{
            background:white;
            color:black;
            width:35px;
            height:35px;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:24px;
            font-weight:bold;
            cursor:pointer;
        }

        /* NAVBAR */

        .navbar{
            background:#b58cf3;
            display:flex;
            justify-content:center;
            gap:60px;
            padding:12px 0;
            font-weight:bold;
        }

        .menu{
            position:relative;
        }

        .menu button{
            background:none;
            border:none;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
        }

        .dropdown{
            position:absolute;
            top:40px;
            left:0;
            background:#d9d9d9;
            width:180px;
            border:1px solid #999;
            display:none;
            flex-direction:column;
            z-index:999;
        }

        .dropdown a{
            padding:12px;
            text-decoration:none;
            color:black;
            border-bottom:1px solid #aaa;
            font-weight:bold;
        }

        .dropdown a:hover{
            background:#c5c5c5;
        }

        /* CONTENT */

        .content{
            height:430px;
            padding:20px;
        }

        /* FOOTER */

        .footer{
            background:#7b2cf5;
            color:white;
            height:35px;
            display:flex;
            justify-content:center;
            align-items:center;
            font-weight:bold;
        }

    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">

        <div class="header-left">
            <div class="logo">
    <img src="{{ asset('image/KSB.png') }}" alt="Logo">
</div>

            <div class="title">
                PERPUSTAKAAN KABUPATEN SUMBAWA BARAT
            </div>
        </div>

        <div class="close-btn"
     onclick="window.location.href='/'">
    X
</div>

    </div>

    <!-- MENU -->
    <div class="navbar">

        <!-- FILE -->
        <div class="menu">
            <button onclick="toggleMenu('fileMenu')">
                File
            </button>

            <div class="dropdown" id="fileMenu">
                <a href="/login">
    Login
</a>
                <a href="/login">
    Logout
</a>
                <a href="#">Exit</a>
            </div>
        </div>

        <!-- DATABASE -->
        <!-- ubah bagian DATABASE di dashboard.blade.php -->

<!-- DATABASE -->
<div class="menu">
    <button onclick="toggleMenu('databaseMenu')">
        Database
    </button>

    <div class="dropdown" id="databaseMenu">

        <a href="/buku">
    Buku
</a>

        <!-- MASUK KE FORM PELAJAR -->
        <a href="/pelajar">
            Pelajar
        </a>

        <a href="/nonpelajar">
    Non Pelajar
</a>

    </div>
</div>

        <!-- TRANSAKSI -->
        <!-- TRANSAKSI -->
<div class="menu">
    <button onclick="toggleMenu('transaksiMenu')">
        Transaksi
    </button>

    <div class="dropdown" id="transaksiMenu">

        <a href="/transaksi/pelajar">
            Peminjaman Pelajar
        </a>

        <a href="/transaksi/nonpelajar">
            Peminjaman Non Pelajar
        </a>

        <a href="/transaksi/pengembalian">
            Pengembalian
        </a>

    </div>
</div>

        <!-- LAPORAN -->
        <div class="menu">
            <button onclick="toggleMenu('laporanMenu')">
                Laporan
            </button>

            <div class="dropdown" id="laporanMenu">
                 <a href="/laporan/buku">
            Buku
        </a>
                <a href="/laporan/anggota">
            Anggota
        </a>
                <a href="/laporan/peminjaman">
            Peminjaman
        </a>
                <a href="/laporan/denda">
            Denda
        </a>
            </div>
        </div>

        <!-- PENGATURAN -->
        <div class="menu">
    <button onclick="toggleMenu('pengaturanMenu')">
        Pengaturan
    </button>

    <div class="dropdown" id="pengaturanMenu">

        <a href="/aturanmain">
            Aturan Main
        </a>

        <a href="/petugas">
            Petugas
        </a>

    </div>
</div>

        <!-- WINDOWS -->
        <div class="menu">
            <button onclick="toggleMenu('windowsMenu')">
                Windows
            </button>

            <div class="dropdown" id="windowsMenu">
                <a href="#">Dascade Horizontal</a>
                <a href="#">Vertikal</a>
            </div>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="content">

    </div>

    <!-- FOOTER -->
    <div class="footer">
        Status Bar
    </div>

    <script>

        function toggleMenu(menuId){

            // tutup semua menu
            let dropdowns = document.querySelectorAll('.dropdown');

            dropdowns.forEach(function(menu){
                if(menu.id !== menuId){
                    menu.style.display = 'none';
                }
            });

            // buka menu yang diklik
            let currentMenu = document.getElementById(menuId);

            if(currentMenu.style.display === 'flex'){
                currentMenu.style.display = 'none';
            }else{
                currentMenu.style.display = 'flex';
            }
        }

        // klik di luar menu = tutup menu
        window.onclick = function(e){

            if(!e.target.matches('button')){

                let dropdowns = document.querySelectorAll('.dropdown');

                dropdowns.forEach(function(menu){
                    menu.style.display = 'none';
                });

            }

        }

    </script>

</body>
</html>