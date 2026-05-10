<!-- resources/views/laporan/anggota.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Anggota</title>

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
            width:950px;
            margin:30px auto;
            background:#b58cf3;
            min-height:900px;
            padding-bottom:50px;
            position:relative;
        }

        /* HEADER */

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

        /* TITLE */

        .title{
            text-align:center;
            font-size:32px;
            font-weight:bold;
            margin-top:20px;
            margin-bottom:40px;
            text-decoration:underline;
        }

        /* DATE */

        .tanggal{
            margin-left:60px;
            margin-bottom:20px;
            font-size:20px;
            font-weight:bold;
        }

        /* TABLE */

        .table-box{
            width:840px;
            background:white;
            margin:0 auto;
            padding:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#ececec;
            font-size:18px;
        }

        table th,
        table td{
            border:2px solid #555;
            padding:15px;
            text-align:center;
        }

        table td{
            height:70px;
        }

        /* SIGNATURE */

        .signature{
            width:280px;
            margin-left:auto;
            margin-right:70px;
            margin-top:60px;
            text-align:center;
            font-size:22px;
            line-height:45px;
        }

        .name{
            margin-top:100px;
        }

        /* BUTTON */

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

        .button-group button:hover{
            background:#5f1ed6;
        }

    </style>

</head>
<body>

    <div class="container">

        <!-- HEADER -->

        <div class="header">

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

                <h3>
                    PERPUSTAKAAN KABUPATEN SUMBAWA BARAT
                </h3>

                Jl. Taliwang, kec.Taliwang,
                Sumbawa Barat, NTB 84455

            </div>

        </div>

        <!-- TITLE -->

        <div class="title">
            Laporan Anggota Perpustakaan
        </div>

        <!-- DATE -->

        <div class="tanggal">
            Tanggal : {{ date('d-m-Y') }}
        </div>

        <!-- TABLE -->

        <div class="table-box">

            <table>

                <thead>

                    <tr>
                        <th>No Anggota</th>
                        <th>Nama</th>
                        <th>NIM/NIS/NIK</th>
                        <th>Sklh/Pkrjn</th>
                        <th>Alamat</th>
                        <th>No.Telp</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>AG001</td>
                        <td>Ahmad</td>
                        <td>221001</td>
                        <td>SMAN 1 Taliwang</td>
                        <td>Taliwang</td>
                        <td>08123456789</td>
                    </tr>

                    <tr>
                        <td>AG002</td>
                        <td>Siti</td>
                        <td>221002</td>
                        <td>Mahasiswa</td>
                        <td>Brang Rea</td>
                        <td>08129876543</td>
                    </tr>

                    <tr>
                        <td>AG003</td>
                        <td>Rina</td>
                        <td>320112233</td>
                        <td>Guru</td>
                        <td>Seteluk</td>
                        <td>082211223344</td>
                    </tr>

                    <tr>
                        <td>AG004</td>
                        <td>Budi</td>
                        <td>99887766</td>
                        <td>Karyawan</td>
                        <td>Maluk</td>
                        <td>085266778899</td>
                    </tr>

                </tbody>

            </table>

        </div>

        <!-- SIGNATURE -->

        <div class="signature">

            Mengetahui,<br>
            Kepala Perpustakaan

            <div class="name">
                (Erna Idawaty)
            </div>

        </div>

        <!-- BUTTON -->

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