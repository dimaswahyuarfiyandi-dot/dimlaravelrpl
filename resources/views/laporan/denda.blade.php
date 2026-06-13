<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Penerimaan Denda</title>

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
}

.header{
    width:100%;
    height:70px;
    background:#7b2cf5;
    position:relative;
}

.close{
    position:absolute;
    top:0;
    right:0;
    width:45px;
    height:45px;
    background:white;
    border:2px solid black;
    text-align:center;
    line-height:40px;
    font-size:35px;
    font-weight:bold;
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
    gap:15px;
}

.logo{
    width:70px;
    height:80px;
    background:white;
}

.logo img{
    width:100%;
    height:100%;
}

.card-text h3{
    font-size:22px;
    margin-bottom:5px;
}

.card-text p{
    font-size:14px;
}

.title{
    text-align:center;
    font-size:24px;
    font-weight:bold;
    margin-top:20px;
}

.tanggal{
    margin-left:150px;
    margin-top:50px;
    font-size:18px;
    font-weight:bold;
}

.table-box{
    width:1050px;
    margin:30px auto;
    background:white;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:3px solid black;
    padding:15px;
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
    margin-top:60px;
    text-align:center;
    font-size:18px;
    line-height:40px;
}

.nama{
    margin-top:90px;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="close" onclick="window.location.href='/dashboard'">
            X
        </div>
    </div>

    <div class="card">

        <div class="logo">
            <img src="{{ asset('image/KSB.png') }}">
        </div>

        <div class="card-text">
            <h3>PERPUSTAKAAN KABUPATEN SUMBAWA BARAT</h3>
            <p>Jl. Raya Taliwang, Kec. Taliwang, Sumbawa Barat, NTB. 84455</p>
        </div>

    </div>
<form action="{{ route('pengembalian.proses') }}" method="POST">
    <div class="title">
        Laporan Penerimaan Denda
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
                    <th>Jumlah Pinjam</th>
                    <th>Terlambat (Hari)</th>
                    <th>Denda / Hari</th>
                    <th>Total Denda</th>
                </tr>
            </thead>

            <tbody>

            @php
                $totalSemuaDenda = 0;
            @endphp

            @foreach($data as $d)

            @php
                $today = date('Y-m-d');
                $telat = 0;

                if($today > $d->tanggal_kembali){
                    $telat = floor(
                        (strtotime($today) - strtotime($d->tanggal_kembali))
                        / 86400
                    );
                }

                $denda = $telat * 1000;

                $totalSemuaDenda += $denda;
            @endphp

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->no_pinjam }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>{{ $telat }}</td>
                <td>Rp 1.000</td>
                <td>Rp {{ number_format($denda,0,',','.') }}</td>
            </tr>

            @endforeach

            <tr>
                <td colspan="5">
                    <b>Total Penerimaan Denda</b>
                </td>

                <td>
                    <b>
                        Rp {{ number_format($totalSemuaDenda,0,',','.') }}
                    </b>
                </td>
            </tr>

            </tbody>

        </table>

    </div>

    <div class="ttd">
        Mengetahui<br>
        Kepala Perpustakaan

        <div class="nama">
            (Erna Idawaty)
        </div>
    </div>

</div>

</body>
</html>