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
    clip-path:polygon(0% 0%,100% 0%,100% 78%,75% 95%,50% 100%,25% 95%,0% 78%);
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

.button-group{
    margin-top:25px;
    display:flex;
    justify-content:center;
    gap:12px;
}

.button-group button{
    width:80px;
    height:40px;
    background:#7b2cf5;
    color:white;
    border:none;
    cursor:pointer;
    font-weight:bold;
    font-size:15px;
    box-shadow:2px 2px 5px rgba(0,0,0,.3);
}

.button-group button:hover{
    background:#5e1fd6;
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
<div style="
width:600px;
margin:20px auto;
background:#d4edda;
color:#155724;
padding:15px;
border-radius:5px;
text-align:center;
font-weight:bold;">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div style="
width:600px;
margin:20px auto;
background:#f8d7da;
color:#721c24;
padding:15px;
border-radius:5px;">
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
    Form Pelajar
    <div class="close">X</div>
</div>

<!-- KARTU -->
<div class="card">
    <div class="logo">
        <img src="{{ asset('image/KSB.png') }}">
    </div>

    <div class="card-text">
        <h3>PERPUSTAKAAN KABUPATEN SUMBAWA BARAT</h3>
        Jl. Raya Taliwang, Kec.Taliwang, Sumbawa Barat, NTB, 84455
    </div>
</div>

<!-- FORM -->
<form action="/anggota/store" method="POST">
@csrf

<input type="hidden" name="jenis" value="pelajar">

<div class="form-box">

<div class="form-group">
    <label>No Anggota</label>
    <input type="text" name="no_anggota">
</div>

<div class="form-group">
    <label>NIM/NIS</label>
    <input type="text" name="nim">
</div>

<div class="form-group">
    <label>Nama Lengkap</label>
    <input type="text" name="nama">
</div>

<div class="form-group">
    <label>Tempat Tanggal Lahir</label>
    <input type="text" name="ttl">
</div>

<div class="form-group">
    <label>Asal Sekolah</label>
    <input type="text" name="sekolah">
</div>

<div class="form-group">
    <label>Alamat</label>
    <input type="text" name="alamat">
</div>

<div class="form-group">
    <label>Kode Pos</label>
    <input type="text" name="kode_pos">
</div>

<div class="form-group">
    <label>No Telp 1</label>
    <input type="text" name="telp1">
</div>

<div class="form-group">
    <label>No Telp 2</label>
    <input type="text" name="telp2">
</div>

<div class="form-group">
    <label>Tanggal Daftar</label>
    <input type="date" name="tanggal_daftar">
</div>

<div class="form-group">
    <label>Nama Orang Tua</label>
    <input type="text" name="nama_ortu">
</div>

<div class="form-group">
    <label>Alamat Orang Tua</label>
    <input type="text" name="alamat_ortu">
</div>

<div class="form-group">
    <label>Telp Orang Tua</label>
    <input type="text" name="telp_ortu">
</div>

</div>

<!-- BUTTON -->
<div class="button-group">

    <!-- Tambah -->
    <button type="reset">
        Tambah
    </button>

    <!-- Simpan -->
    <button type="submit">
        Simpan
    </button>

    <!-- Ubah -->
    <button type="button"
        onclick="alert('Silakan pilih data pada laporan untuk diubah')">
        Ubah
    </button>

    <!-- Hapus -->
    <button type="button"
        onclick="alert('Silakan pilih data pada laporan untuk dihapus')">
        Hapus
    </button>

    <!-- Keluar -->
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

</form>

</div>

</body>
</html>