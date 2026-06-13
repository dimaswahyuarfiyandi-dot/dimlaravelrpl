<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Buku</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

body{
background:#d9d9d9;
}

.container{
width:1000px;
margin:30px auto;
background:#b58cf3;
min-height:900px;
padding-bottom:50px;
}

.header{
background:#7b2cf5;
height:60px;
position:relative;
}

.close{
position:absolute;
right:10px;
top:8px;
width:40px;
height:40px;
background:white;
display:flex;
justify-content:center;
align-items:center;
font-size:28px;
font-weight:bold;
cursor:pointer;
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
background:white;
}

.logo img{
width:100%;
height:100%;
object-fit:cover;
}

.title{
text-align:center;
font-size:30px;
font-weight:bold;
text-decoration:underline;
margin-bottom:40px;
}

.table-box{
width:900px;
margin:auto;
background:white;
padding:20px;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#ececec;
}

table th, table td{
border:2px solid #666;
padding:10px;
text-align:center;
}

.button-group{
margin-top:40px;
display:flex;
justify-content:center;
gap:20px;
}

button{
background:#7b2cf5;
color:white;
border:none;
padding:12px 20px;
cursor:pointer;
font-weight:bold;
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
  <p>Jl. Raya Taliwang, Kec. Taliwang, Sumbawa Barat, NTB. 84455</p>
</div>
</div>

<div class="title">
Laporan Keadaan Buku
</div>
<div class="tanggal">
    Tanggal : ........
</div>
<div class="table-box">

<table>
<thead>
<tr>
<th>No</th>
<th>Kode Buku</th>
<th>Judul</th>
<th>Pengarang</th>
<th>Penerbit</th>
<th>Jumlah</th>
</tr>
</thead>

<tbody>

@foreach($data as $b)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $b->kode_buku }}</td>
<td>{{ $b->judul }}</td>
<td>{{ $b->pengarang }}</td>
<td>{{ $b->penerbit }}</td>
<td>{{ $b->jumlah_eksempler }}</td>
</tr>
@endforeach

</tbody>
</table>

</div>



</div>

</body>
</html>