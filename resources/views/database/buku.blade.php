<!-- resources/views/buku.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Buku</title>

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
            width:650px;
            margin:20px auto;
            background:#b58cf3;
            min-height:980px;
            position:relative;
        }

        /* HEADER */

        .header{
            background:#7b2cf5;
            color:white;
            height:60px;
            display:flex;
            align-items:center;
            justify-content:center;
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

.card-text h3{
    font-size:20px;
    margin-bottom:5px;
    line-height:28px;
}

.card-text{
    font-size:15px;
    line-height:22px;
}

        /* FORM */

        .form-box{
            width:480px;
            background:#ece8f5;
            margin:20px auto;
            padding:30px;
        }

        .form-group{
            display:flex;
            align-items:center;
            margin-bottom:16px;
        }

        .form-group label{
            width:180px;
            font-weight:bold;
            font-size:17px;
        }

        .form-group input{
            width:220px;
            height:35px;
            border:1px solid #aaa;
            padding-left:10px;
        }

        /* BUTTON */

        .button-group{
            margin-top:25px;
            display:flex;
            justify-content:center;
            gap:15px;
        }

        .button-group button{
            background:#7b2cf5;
            color:white;
            border:none;
            padding:10px 18px;
            font-weight:bold;
            cursor:pointer;
        }

        .button-group button:hover{
            background:#5f1ed6;
        }

        /* NAVIGATION */

        .nav-button{
            margin-top:40px;
            display:flex;
            justify-content:center;
            gap:25px;
            padding-bottom:40px;
        }

        .nav-button button{
            width:70px;
            height:45px;
            font-size:25px;
            font-weight:bold;
            cursor:pointer;
        }

    </style>

</head>
<body>

    <div class="container">

        <!-- HEADER -->
        <div class="header">

            Form Buku

            <div class="close">
                X
            </div>

        </div>

        <!-- CARD -->
        <div class="card">

            <div class="logo">
    <img src="{{ asset('image/KSB.png') }}" alt="Logo">
</div>

            <div class="card-text">
                <h3>PERPUSTAKAAN KABUPATEN SUMBAWA BARAT</h3>
                Jl. Raya Taliwang, Kec. Taliwang, Sumbawa Barat, NTB. 84455
            </div>

        </div>

        <!-- FORM -->
        <div class="form-box">

            <div class="form-group">
                <label>Kode Buku</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>No UDC</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>No Reg</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Judul</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Pengarang</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Kota Terbit</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Bahasa</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Edisi</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Jumlah Eksempler</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Subjek Utama</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Subjek Tambahan</label>
                <input type="text">
            </div>

        </div>

        <!-- BUTTON -->
        <div class="button-group">

            <button>Tambah</button>
            <button>Simpan</button>
            <button>Ubah</button>
            <button>Hapus</button>

            <button onclick="window.location.href='/dashboard'">
                Keluar
            </button>

        </div>

        <!-- NAVIGATION -->
        <div class="nav-button">

            <button>&#9664;&#9664;</button>
            <button>&#9664;</button>
            <button>&#9654;</button>
            <button>&#9654;&#9654;</button>

        </div>

    </div>

</body>
</html>