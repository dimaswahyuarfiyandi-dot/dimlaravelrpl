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
            min-height:1200px;
            border-radius:10px;
            box-shadow:0 0 15px rgba(0,0,0,0.2);
        }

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
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:25px;
            cursor:pointer;
        }

        .card{
            width:600px;
            background:#7b2cf5;
            color:white;
            margin:30px auto;
            padding:15px;
            display:flex;
            gap:15px;
            border-radius:10px;
        }

        .logo{
            width:45px;
            height:60px;
            background:white;
        }

        .logo img{
            width:100%;
            height:100%;
        }

        .form-box{
            width:560px;
            background:#ece8f5;
            margin:20px auto;
            padding:25px;
            border-radius:10px;
        }

        .form-group{
            display:flex;
            margin-bottom:12px;
        }

        .form-group label{
            width:180px;
            font-weight:bold;
        }

        .form-group input{
            flex:1;
            height:35px;
            padding-left:10px;
            border:1px solid #999;
            border-radius:5px;
        }

        .form-group input:focus{
            border:1px solid #7b2cf5;
        }

        .button-group{
            margin-top:20px;
            text-align:center;
        }

        .button-group button{
            background:#7b2cf5;
            color:white;
            border:none;
            padding:10px 20px;
            margin:5px;
            cursor:pointer;
            border-radius:5px;
        }

        .button-group button:hover{
            background:#5f1ed6;
        }

        .navigator{
    width:560px;
    margin:30px auto;
    display:flex;
    justify-content:space-evenly;
}

.navigator button{
    width:90px;
    height:55px;
    font-size:34px;
    font-weight:bold;
    background:white;
    border:2px solid #888;
    cursor:pointer;
}

.navigator button:hover{
    background:#ececec;
}
    </style>
</head>

<body>
@if(session('success'))
<div style="width:600px;margin:20px auto;background:#d4edda;color:#155724;padding:15px;border-radius:5px;text-align:center;">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div style="width:600px;margin:20px auto;background:#f8d7da;color:#721c24;padding:15px;border-radius:5px;">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="container">

    <!-- HEADER -->
    <div class="header">
        Form Buku
        <div class="close" onclick="window.location.href='/dashboard'">X</div>
    </div>

    <!-- CARD -->
    <div class="card">
        <div class="logo">
            <img src="{{ asset('image/KSB.png') }}">
        </div>

        <div>
            <b>PERPUSTAKAAN KABUPATEN SUMBAWA BARAT</b><br><br>
            JL. Raya Taliwang, Kec.Taliwang, Sumbawa Barat, NTB, 84455
        </div>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div style="background:#d4edda;padding:10px;margin:10px;border-radius:5px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR -->
    @if($errors->any())
        <div style="background:#f8d7da;padding:10px;margin:10px;border-radius:5px;">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <!-- FORM -->
    <form action="/buku/store" method="POST">
    @csrf

    <div class="form-box">

        <div class="form-group">
            <label>Kode Buku</label>
            <input type="text" name="kode_buku" required>
        </div>

        <div class="form-group">
            <label>No UDC</label>
            <input type="text" name="no_udc">
        </div>

        <div class="form-group">
            <label>No Registrasi</label>
            <input type="text" name="no_reg">
        </div>

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="judul" required>
        </div>

        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit">
        </div>

        <div class="form-group">
            <label>Pengarang</label>
            <input type="text" name="pengarang">
        </div>

        <div class="form-group">
            <label>Tahun Terbit</label>
            <input type="text" name="tahun_terbit">
        </div>

        <div class="form-group">
            <label>Kota Terbit</label>
            <input type="text" name="kota_terbit">
        </div>

        <div class="form-group">
            <label>Bahasa</label>
            <input type="text" name="bahasa">
        </div>

        <div class="form-group">
            <label>Edisi</label>
            <input type="text" name="edisi">
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <input type="text" name="deskripsi">
        </div>

        <div class="form-group">
            <label>ISBN</label>
            <input type="text" name="isbn">
        </div>

        <div class="form-group">
            <label>Jumlah Eksempler</label>
            <input type="number" name="jumlah_eksempler">
        </div>

        <div class="form-group">
            <label>Subjek Utama</label>
            <input type="text" name="subjek_utama">
        </div>

        <div class="form-group">
            <label>Subjek Tambahan</label>
            <input type="text" name="subjek_tambahan">
        </div>

        

    </div>
<div class="button-group">

    <button type="reset">
        Tambah
    </button>

    <button type="submit">
        Simpan
    </button>

    <button type="button"
        onclick="window.location.href='/buku/edit/1'">
        Ubah
    </button>

    <button type="button"
        onclick="if(confirm('Hapus data?')) window.location.href='/buku/delete/1'">
        Hapus
    </button>

    <button type="button"
        onclick="window.location.href='/dashboard'">
        Keluar
    </button>

</div>

<!-- Tombol Navigasi -->
<div class="navigator">

    <button>&#9664;&#9664;</button>

    <button>&#9664;</button>

    <button>&#9654;</button>

    <button>&#9654;&#9654;</button>

</div>

</body>
</html>