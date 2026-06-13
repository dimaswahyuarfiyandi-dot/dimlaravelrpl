<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Peminjaman</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#2f2f2f;
}

.container{
    width:1350px;
    min-height:950px;
    margin:auto;
    background:#b59cf3;
    position:relative;
}

.header{
    width:100%;
    height:70px;
    background:#7b2cf5;
}

.close{
    position:absolute;
    top:0;
    right:0;
    width:45px;
    height:45px;
    background:white;
    border:2px solid black;
    font-size:35px;
    font-weight:bold;
    text-align:center;
    line-height:40px;
    cursor:pointer;
}

.card{
    width:900px;
    margin:40px auto;
    background:#7b2cf5;
    color:white;
    padding:15px;
    display:flex;
    align-items:center;
}

.logo{
    width:70px;
    height:80px;
    background:white;
    margin-right:15px;
}

.logo img{
    width:100%;
    height:100%;
}

.card h3{
    font-size:22px;
    margin-bottom:5px;
}

.alamat{
    font-size:14px;
}

.title{
    text-align:center;
    font-size:22px;
    font-weight:bold;
    text-decoration:underline;
    margin-top:20px;
}

.tanggal{
    margin-left:70px;
    margin-top:50px;
    font-size:18px;
    font-weight:bold;
}

.table-box{
    width:1100px;
    margin:30px auto;
    background:white;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:2px solid black;
    padding:12px;
    text-align:center;
    height:60px;
}

table th{
    background:#f3f3f3;
}

.ttd{
    width:300px;
    margin-left:auto;
    margin-right:120px;
    text-align:center;
    margin-top:70px;
    font-size:18px;
    line-height:40px;
}

.nama{
    margin-top:90px;
}

.button-group{
    display:none;
}
</style>
</head>

<body>

<div class="container">

<div class="header">
<div class="close" onclick="window.location.href='/dashboard'">X</div>
</div>

<div class="card">
    <div class="logo">
        <img src="{{ asset('image/KSB.png') }}">
    </div>

    <div>
        <h3>PERPUSTAKAAN KABUPATEN SUMBAWA BARAT</h3>
        <div class="alamat">
            Jl. Raya Taliwang, Kec. Taliwang, Sumbawa Barat, NTB. 84455
        </div>
    </div>
</div>

<div class="title">
Laporan Data Peminjaman
</div>

<div class="tanggal">
Tanggal : {{ date('d-m-Y') }}
</div>

<div class="table-box">

<table>
<thead>
<tr>
<th>No</th>
<th>No Pinjam</th>
<th>Kode Buku</th>
<th>Judul</th>
<th>Pengarang</th>
<th>Tgl Kembali</th>
<th>Jumlah</th>
</tr>
</thead>

<tbody>

@if($data->count() > 0)

@foreach($data as $d)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $d->no_pinjam }}</td>
<td>{{ $d->kode_buku }}</td>
<td>{{ optional($d->buku)->judul ?? '-' }}</td>
<td>{{ optional($d->buku)->pengarang ?? '-' }}</td>
<td>{{ $d->tanggal_kembali }}</td>
<td>{{ $d->jumlah }}</td>
</tr>
@endforeach

@else
<tr>
<td colspan="7">Belum ada data peminjaman</td>
</tr>
@endif

</tbody>

</table>

</div>

<div class="ttd">
    Mengetahui,<br>
    Kepala Perpustakaan

    <div class="nama">
        (Erna Idawaty)
    </div>
</div>

</div>

</body>
</html>