<!-- resources/views/aturanmain.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aturan Main Perpustakaan</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#a67df3;
        }

        .container{
            width:850px;
            margin:20px auto;
            background:#b58cf3;
            min-height:850px;
            padding-bottom:40px;
        }

        /* HEADER */

        .header{
            background:#7b2cf5;
            color:white;
            height:60px;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:28px;
            font-weight:bold;
            position:relative;
        }

        .close{
            position:absolute;
            right:15px;
            top:10px;
            width:40px;
            height:40px;
            background:white;
            color:black;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:30px;
            font-weight:bold;
            cursor:pointer;
        }

        /* CARD */

        .card{
            width:600px;
            background:#7b2cf5;
            color:white;
            margin:40px auto;
            padding:15px 25px;
            display:flex;
            align-items:center;
            gap:15px;
            border-radius:10px;
        }

        .logo{
            width:45px;
            height:60px;
            overflow:hidden;
            flex-shrink:0;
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

        .card-text h3{
            font-size:20px;
            margin-bottom:5px;
            line-height:28px;
        }

        .card-text{
            font-size:15px;
            line-height:22px;
        }

        /* CONTENT */

        .content-box{
            width:720px;
            background:#ece8f5;
            margin:30px auto;
            padding:35px;
            border-radius:10px;
        }

        .title{
            text-align:center;
            font-size:30px;
            font-weight:bold;
            margin-bottom:30px;
            color:#4d148f;
        }

        .rules{
            font-size:18px;
            line-height:35px;
            color:#222;
        }

        .rules ol{
            padding-left:25px;
        }

        .rules li{
            margin-bottom:15px;
        }

        /* BUTTON */

        .button-group{
            margin-top:35px;
            display:flex;
            justify-content:center;
        }

        .button-group button{
            background:#7b2cf5;
            color:white;
            border:none;
            padding:14px 25px;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
        }

        .button-group button:hover{
            background:#5f1ed6;
        }

    </style>

</head>
<body>

    <div class="container">

        <!-- HEADER -->

        <div class="header">

            Aturan Main Perpustakaan

            <div class="close"
                 onclick="window.location.href='/dashboard'">
                X
            </div>

        </div>

        <!-- CARD -->

        <div class="card">

            <div class="logo">
                <img src="{{ asset('image/KSB.png') }}" alt="Logo">
            </div>

            <div class="card-text">

                <h3>
                    PERPUSTAKAAN KABUPATEN SUMBAWA BARAT
                </h3>

                Jl. Raya Taliwang, Kec. Taliwang,
                Sumbawa Barat, NTB 84455

            </div>

        </div>

        <!-- CONTENT -->

        <div class="content-box">

            <div class="title">
                Tata Tertib Pengunjung
            </div>

            <div class="rules">

                <ol>

                    <li>
                        Pengunjung wajib menjaga ketenangan di area perpustakaan.
                    </li>

                    <li>
                        Dilarang membawa makanan dan minuman ke dalam ruang baca.
                    </li>

                    <li>
                        Buku yang dipinjam wajib dikembalikan sesuai tanggal pengembalian.
                    </li>

                    <li>
                        Keterlambatan pengembalian buku akan dikenakan denda.
                    </li>

                    <li>
                        Buku yang hilang atau rusak wajib diganti sesuai ketentuan perpustakaan.
                    </li>

                    <li>
                        Setiap anggota maksimal meminjam 3 buku dalam satu kali transaksi.
                    </li>

                    <li>
                        Pengunjung wajib menjaga kebersihan dan fasilitas perpustakaan.
                    </li>

                    <li>
                        Dilarang mencoret, merobek, atau merusak buku perpustakaan.
                    </li>

                    <li>
                        Petugas berhak memberikan sanksi kepada pelanggar aturan.
                    </li>

                </ol>

            </div>

        </div>

        <!-- BUTTON -->

        <div class="button-group">

            <button onclick="window.location.href='/dashboard'">
                Kembali
            </button>

        </div>

    </div>

</body>
</html>