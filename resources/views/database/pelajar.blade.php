<!-- resources/views/pelajar.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pelajar</title>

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
            width:700px;
            margin:20px auto;
            background:#b58cf3;
            min-height:900px;
            position:relative;
        }

        /* HEADER */

        .header{
            background:#7b2cf5;
            height:60px;
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:30px;
            font-weight:bold;
            position:relative;
        }

        .close{
            position:absolute;
            right:15px;
            top:10px;
            background:white;
            color:black;
            width:40px;
            height:40px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
            font-size:30px;
        }

        /* KARTU */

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
            width:520px;
            background:#e9e4f2;
            margin:20px auto;
            padding:30px;
        }

        .form-group{
            display:flex;
            align-items:center;
            margin-bottom:18px;
        }

        .form-group label{
            width:180px;
            font-weight:bold;
            font-size:18px;
        }

        .form-group input{
            width:250px;
            height:38px;
            border:1px solid #aaa;
            padding-left:10px;
        }

        /* BUTTON */

        .button-group{
            margin-top:30px;
            display:flex;
            justify-content:center;
            gap:15px;
        }

        .button-group button{
            background:#7b2cf5;
            color:white;
            border:none;
            padding:12px 20px;
            cursor:pointer;
            font-weight:bold;
        }

        .button-group button:hover{
            background:#6320d3;
        }

        /* NAVIGASI */

        .nav-button{
            margin-top:50px;
            display:flex;
            justify-content:center;
            gap:25px;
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

        <!-- KARTU -->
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
                <label>No Anggota</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>NIM/NIS</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Tempat Tanggal Lahir</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Asal Sekolah</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Kode Pos</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>No Telp 1</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>No Telp 2</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Tanggal Daftar</label>
                <input type="date">
            </div>

            <div class="form-group">
                <label>Nama Orang Tua</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Alamat Orang Tua</label>
                <input type="text">
            </div>

            <div class="form-group">
                <label>Telp Orang Tua</label>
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

        <!-- NAVIGASI -->
        <div class="nav-button">

            <button>&#9664;&#9664;</button>
            <button>&#9664;</button>
            <button>&#9654;</button>
            <button>&#9654;&#9654;</button>

        </div>

    </div>

</body>
</html>