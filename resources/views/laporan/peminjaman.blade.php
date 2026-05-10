<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman</title>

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

        .title{
            text-align:center;
            font-size:30px;
            font-weight:bold;
            text-decoration:underline;
            margin-bottom:40px;
        }

        .tanggal{
            margin-left:60px;
            margin-bottom:20px;
            font-size:18px;
            font-weight:bold;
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

        table th,
        table td{
            border:2px solid #666;
            padding:14px;
            text-align:center;
        }

        .signature{
            width:260px;
            margin-left:auto;
            margin-right:80px;
            margin-top:60px;
            text-align:center;
            font-size:20px;
            line-height:40px;
        }

        .name{
            margin-top:90px;
        }

        .button-group{
            margin-top:40px;
            display:flex;
            justify-content:center;
            gap:20px;
        }

        .button-group button{
            background:#7b2cf5;
            color:white;
            border:none;
            padding:15px 25px;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
        }

    </style>

</head>
<body>

    <div class="container">

        <div class="header">

            <div class="close">
                X
            </div>

        </div>

        <div class="card">

            <div class="logo">
    <img src="{{ asset('image/KSB.png') }}" alt="Logo">
</div>

            <div class="card-text">

                <h3>
                    PERPUSTAKAAN KABUPATEN SUMBAWA BARAT
                </h3>

                Jl. Taliwang, Kec.Taliwang,
                Sumbawa Barat, NTB 84455

            </div>

        </div>

        <div class="title">
            Laporan Peminjaman Buku
        </div>

        <div class="tanggal">
            Tanggal : {{ date('d-m-Y') }}
        </div>

        <div class="table-box">

            <table>

                <thead>

                    <tr>
                        <th>No Pinjam</th>
                        <th>No Anggota</th>
                        <th>Nama</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>PJ001</td>
                        <td>AG001</td>
                        <td>Ahmad</td>
                        <td>Laravel Dasar</td>
                        <td>01-05-2026</td>
                        <td>07-05-2026</td>
                    </tr>

                    <tr>
                        <td>PJ002</td>
                        <td>AG002</td>
                        <td>Siti</td>
                        <td>PHP Pemula</td>
                        <td>02-05-2026</td>
                        <td>08-05-2026</td>
                    </tr>

                    <tr>
                        <td>PJ003</td>
                        <td>AG003</td>
                        <td>Rina</td>
                        <td>MySQL</td>
                        <td>03-05-2026</td>
                        <td>09-05-2026</td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="signature">

            Mengetahui,<br>
            Kepala Perpustakaan

            <div class="name">
                (Erna Idawaty)
            </div>

        </div>

        <div class="button-group">

            <button onclick="window.print()">
                Cetak
            </button>

            <button onclick="window.location.href='/dashboard'">
                Keluar
            </button>

        </div>

    </div>

</body>
</html>