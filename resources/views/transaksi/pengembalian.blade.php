<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Pengembalian Pelajar</title>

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
    width:900px;
    margin:25px auto;
    background:#b58cf3;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
    overflow:hidden;
    padding-bottom:40px;
}

.header{
    background:#7b2cf5;
    color:white;
    height:70px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:30px;
    font-weight:bold;
    position:relative;
}

.close{
    position:absolute;
    right:15px;
    top:15px;
    width:40px;
    height:40px;
    background:white;
    color:black;
    border-radius:8px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:25px;
    font-weight:bold;
    cursor:pointer;
}

.close:hover{
    background:#f0f0f0;
}

.card{
    width:720px;
    background:#7b2cf5;
    color:white;
    margin:30px auto;
    padding:18px 25px;
    display:flex;
    align-items:center;
    gap:18px;
    border-radius:12px;
}

.logo{
    width:60px;
    height:70px;
    background:white;
    border-radius:8px;
    overflow:hidden;
}

.logo img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.card h3{
    margin-bottom:5px;
}

.form-wrapper{
    width:800px;
    margin:auto;
    background:#ece8f5;
    border-radius:12px;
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
    font-size:16px;
    color:#333;
}

.form-group input{
    flex:1;
    height:40px;
    border:1px solid #c7c7c7;
    border-radius:6px;
    padding:0 12px;
    font-size:14px;
}

.form-group input:focus{
    outline:none;
    border:2px solid #7b2cf5;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    margin-top:20px;
    border-radius:8px;
    overflow:hidden;
}

table th{
    background:#7b2cf5;
    color:white;
    padding:12px;
}

table td{
    border:1px solid #ddd;
    padding:10px;
}

table input{
    width:100%;
    height:38px;
    border:1px solid #ccc;
    border-radius:5px;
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
    padding:12px 22px;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.button-group button:hover{
    background:#5f1ed6;
    transform:translateY(-2px);
}
</style>
</head>

<body>

<div class="container">

<div class="header">
    Form Pengembalian
    <div class="close" onclick="window.location.href='/dashboard'">X</div>
</div>

    <div class="card">
        <div class="logo">
            <img src="{{ asset('image/KSB.png') }}" alt="Logo">
        </div>

        <div>
            <h3>PERPUSTAKAAN KABUPATEN SUMBAWA BARAT</h3>
            <p>Jl. Raya Taliwang, Kec. Taliwang, Sumbawa Barat, NTB. 84455</p>
        </div>
    </div>

<div class="form-wrapper">

<form action="{{ route('pengembalian.proses') }}" method="POST">
@csrf

<div class="form-group">
    <label>No Pinjam</label>
    <input type="text" name="no_pinjam" required>
</div>

<div class="form-group">
    <label>Tanggal Kembali</label>
    <input type="date" name="tgl_kembali" required>
</div>

<div class="form-group">
    <label>Terlambat (hari)</label>
    <input type="text" name="terlambat" >
</div>

<div class="form-group">
    <label>Denda</label>
    <input type="text" name="denda" >
</div>

<table>
<thead>
<tr>
    <th>Kode Buku</th>
    <th>Judul</th>
</tr>
</thead>
<tbody>
<tr>
    <td><input type="text" name="kode_buku" required></td>
    <td><input type="text" id="judul" ></td>
</tr>
</tbody>
</table>

<div class="button-group">
    <button type="submit">Simpan</button>
    <button type="button" onclick="window.location.href='/dashboard'">Keluar</button>
</div>

</form>

</div>
</div>

</body>
</html>