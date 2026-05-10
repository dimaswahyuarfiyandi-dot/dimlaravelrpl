<!-- resources/views/pengembalian/pelajar.blade.php -->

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
            width:850px;
            margin:20px auto;
            background:#b58cf3;
            min-height:850px;
            padding-bottom:40px;
        }

        /* HEADER */

        .header{
            background:#7b2cf5;
            color:white;
            height:60px;
            display:flex;
            justify-content:center;
            align-items:center;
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

        .form-wrapper{
            width:750px;
            margin:20px auto;
        }

        .top-form{
            display:flex;
            justify-content:space-between;
            margin-bottom:30px;
        }

        .form-left,
        .form-right{
            width:45%;
        }

        .form-group{
            display:flex;
            align-items:center;
            margin-bottom:18px;
        }

        .form-group label{
            width:150px;
            font-weight:bold;
            font-size:17px;
        }

        .form-group input{
            width:220px;
            height:38px;
            border:1px solid #aaa;
            padding-left:10px;
        }

        /* TABLE */

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        table th{
            background:#ece8f5;
        }

        table th,
        table td{
            border:1px solid black;
            padding:10px;
            text-align:center;
        }

        table input{
            width:100%;
            border:none;
            height:35px;
            padding-left:10px;
        }

        /* BUTTON */

        .button-group{
            margin-top:40px;
            display:flex;
            justify-content:center;
            gap:20px;
        }

        .left-button{
            display:flex;
            gap:15px;
        }

        .left-button button,
        .right-button button{
            background:#7b2cf5;
            color:white;
            border:none;
            padding:12px 18px;
            font-weight:bold;
            cursor:pointer;
        }

        .left-button button:hover,
        .right-button button:hover{
            background:#5f1ed6;
        }

    </style>

</head>
<body>

    <div class="container">

        <!-- HEADER -->

        <div class="header">

            Form Pengembalian Pelajar

            <div class="close"
                 onclick="window.location.href='/dashboard'">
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

                Jl. Raya Taliwang, Kec. Taliwang,
                Sumbawa Barat, NTB 84455

            </div>

        </div>

        <!-- FORM -->

        <div class="form-wrapper">

            <form action="" method="POST">

                @csrf

                <div class="top-form">

                    <!-- LEFT -->

                    <div class="form-left">

                        <div class="form-group">
                            <label>No Kembali</label>
                            <input type="text" name="no_kembali">
                        </div>

                        <div class="form-group">
                            <label>No Pinjam</label>
                            <input type="text" name="no_pinjam">
                        </div>

                        <div class="form-group">
                            <label>Tgl Kembali</label>
                            <input type="date" name="tgl_kembali">
                        </div>

                    </div>

                    <!-- RIGHT -->

                    <div class="form-right">

                        <div class="form-group">
                            <label>No Anggota</label>
                            <input type="text" name="no_anggota">
                        </div>

                        <div class="form-group">
                            <label>Terlambat</label>
                            <input type="text" name="terlambat">
                        </div>

                        <div class="form-group">
                            <label>Denda</label>
                            <input type="text" name="denda">
                        </div>

                    </div>

                </div>

                <!-- TABLE -->

                <table>

                    <thead>

                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Jumlah</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="number"></td>
                        </tr>

                        <tr>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="number"></td>
                        </tr>

                        <tr>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="number"></td>
                        </tr>

                    </tbody>

                </table>

                <!-- BUTTON -->

                <div class="button-group">

                    <div class="left-button">

                        <button type="button">
                            Tambah
                        </button>

                        <button type="submit">
                            Simpan
                        </button>

                        <button type="button">
                            Ubah
                        </button>

                        <button type="button">
                            Hapus
                        </button>

                    </div>

                    <div class="right-button">

                        <button type="button"
                            onclick="window.location.href='/dashboard'">

                            Keluar

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</body>
</html>