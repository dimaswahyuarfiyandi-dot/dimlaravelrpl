<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Peminjaman</title>
        .kolom-jumlah{
            width:80px;
        }
        .jumlah{
            width:60px;
            height:30px;
            text-align:center;
        }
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
                0% 0%,100% 0%,100% 78%,75% 95%,50% 100%,25% 95%,0% 78%
            );
            border:2px solid white;
        }

        .logo img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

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
        }

        .form-group input,
        .form-group select{
            width:220px;
            height:38px;
            border:1px solid #aaa;
            padding-left:10px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        table th,
        table td{
            border:1px solid black;
            padding:10px;
            text-align:center;
        }

        table select{
            width:100%;
            height:35px;
        }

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

       button{
    background:#7b2cf5;
    color:white;
    border:none;
    padding:12px 18px;
    font-weight:bold;
    cursor:pointer;
}

    table th:nth-child(5),
    table td:nth-child(5){
        width:80px;
    }

    .kolom-jumlah{
        width:80px;
    }

    .jumlah{
        width:60px;
        height:30px;
        text-align:center;
    }

    </style>
</head>

<body>

<div class="container">

    <div class="header">
        Form Peminjaman Pelajar
        <div class="close">X</div>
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

    <div class="form-wrapper">

        <form action="/peminjaman/store" method="POST">
        @csrf

        <div class="top-form">

            <div class="form-left">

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

            <div class="form-right">

                <!-- 🔥 SUDAH DINAMIS -->
                <div class="form-group">
                    <label>Anggota</label>
                    <select name="no_anggota">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($anggota as $a)
                            <option value="{{ $a->no_anggota }}">
                                {{ $a->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Kode Petugas</label>
                    <select name="kode_petugas">
                        <option value="">-- Pilih --</option>
                        <option value="PTG001">PTG001</option>
                        <option value="PTG002">PTG002</option>
                    </select>
                </div>

            </div>

        </div>

        <!-- 🔥 TABLE SUDAH TERHUBUNG -->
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
                    <td>
                        <select name="kode_buku">
                            <option value=""> </option>
                            @foreach($buku as $b)
                                <option value="{{ $b->kode_buku }}">
                                    {{ $b->kode_buku }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td><select name="judul">
                        <option value=""> </option>
                            @foreach($buku as $b)
                                <option value="{{ $b->judul }}">
                                    {{ $b->judul }}
                                </option>
                            @endforeach
                        </select></td>

                    <td><select name="pengarang">
                        <option value=""> </option>
                            @foreach($buku as $b)
                                <option value="{{ $b->pengarang }}">
                                    {{ $b->pengarang }}
                                </option>
                            @endforeach
                        </select></td>

                    <td><select name="penerbit">
                        <option value=""> </option>
                            @foreach($buku as $b)
                                <option value="{{ $b->penerbit }}">
                                    {{ $b->penerbit }}
                                </option>
                            @endforeach
                        </select></td>
                    <td class="kolom-jumlah">
                    <input type="number" name="jumlah" class="jumlah"></td>
                </tr>
            </tbody>
        </table>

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

        </div>

        </form>

    </div>

</div>

</body>
</html>