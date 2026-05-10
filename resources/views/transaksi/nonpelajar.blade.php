<!-- resources/views/peminjaman/nonpelajar.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman Non Pelajar</title>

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
            width:1100px;
            margin:20px auto;
            background:#b58cf3;
            min-height:850px;
            padding-bottom:40px;
            position:relative;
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
            right:10px;
            top:8px;
            width:45px;
            height:45px;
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

        /* TOP FORM */

        .top-form{
            width:850px;
            margin:20px auto 40px auto;
            display:flex;
            justify-content:space-between;
        }

        .left-form,
        .right-form{
            width:45%;
        }

        .form-group{
            display:flex;
            align-items:center;
            margin-bottom:20px;
        }

        .form-group label{
            width:180px;
            font-size:18px;
            font-weight:bold;
        }

        .form-group input,
        .form-group select{
            width:250px;
            height:40px;
            border:1px solid #888;
            padding-left:10px;
            font-size:16px;
        }

        /* TABLE */

        .table-box{
            width:950px;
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
        }

        table th,
        table td{
            border:1px solid #555;
            padding:15px;
            text-align:center;
        }

        table input{
            width:100%;
            height:35px;
            border:none;
            padding-left:10px;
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
            padding:15px 30px;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
        }

        .button-group button:hover{
            background:#5e18d6;
        }

    </style>

</head>
<body>

    <div class="container">

        <!-- HEADER -->
        <div class="header">

            Form Peminjaman Non Pelajar

            <div class="close">
                X
            </div>

        </div>

        <!-- CARD -->
        <div class="card">

            <div class="logo"></div>

            <div class="card-text">

                <h3>
                    PERPUSTAKAAN KABUPATEN SUMBAWA BARAT
                </h3>

                JL. Raya Taliwang, Kec.Taliwang,
                Sumbawa Barat, NTB, 84455

            </div>

        </div>

        <!-- FORM -->

        <form action="" method="POST">

            @csrf

            <div class="top-form">

                <!-- LEFT -->

                <div class="left-form">

                    <div class="form-group">
                        <label>No Pinjam</label>
                        <input type="text" name="no_pinjam">
                    </div>

                    <div class="form-group">
                        <label>Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam">
                    </div>

                    <div class="form-group">
                        <label>Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali">
                    </div>

                </div>

                <!-- RIGHT -->

                <div class="right-form">

                    <div class="form-group">
                        <label>No Anggota</label>
                        <input type="text" name="no_anggota">
                    </div>

                    <div class="form-group">

                        <label>Kode Petugas</label>

                        <select name="kode_petugas">

                            <option value="">
                                -- Pilih --
                            </option>

                            <option value="PTG001">
                                PTG001
                            </option>

                            <option value="PTG002">
                                PTG002
                            </option>

                        </select>

                    </div>

                </div>

            </div>

            <!-- TABLE -->

            <div class="table-box">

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

                        <tr>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="text"></td>
                            <td><input type="number"></td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- BUTTON -->

            <div class="button-group">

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

                <button type="button"
                        onclick="window.location.href='/dashboard'">

                    Keluar

                </button>

            </div>

        </form>

    </div>

</body>
</html>