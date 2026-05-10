<!-- resources/views/login.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#a67df3;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-box{
            width:450px;
            background:#b58cf3;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.2);
        }

        /* HEADER */

        .header{
            background:#7b2cf5;
            color:white;
            padding:20px;
            text-align:center;
            position:relative;
        }

        .header h2{
            font-size:28px;
            margin-bottom:15px;
        }

        .logo-area{
            display:flex;
            justify-content:center;
            align-items:center;
            gap:15px;
        }

        .logo{
            width:45px;
            height:60px;
            overflow:hidden;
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

        .title{
            text-align:left;
            font-size:16px;
            line-height:24px;
            font-weight:bold;
        }

        /* FORM */

        .form-box{
            padding:40px;
        }

        .form-group{
            margin-bottom:25px;
        }

        .form-group label{
            display:block;
            margin-bottom:10px;
            font-weight:bold;
            font-size:18px;
        }

        .form-group input{
            width:100%;
            height:45px;
            border:none;
            padding:0 15px;
            font-size:16px;
            border-radius:5px;
        }

        /* BUTTON */

        .button-group{
            margin-top:35px;
            display:flex;
            justify-content:center;
            gap:20px;
        }

        .button-group button{
            background:#7b2cf5;
            color:white;
            border:none;
            padding:12px 30px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            border-radius:5px;
        }

        .button-group button:hover{
            background:#5d1fd1;
        }

    </style>

</head>
<body>

    <div class="login-box">

        <!-- HEADER -->

        <div class="header">

            <h2>LOGIN</h2>

            <div class="logo-area">

                <div class="logo">
                    <img src="{{ asset('image/KSB.png') }}" alt="Logo">
                </div>

                <div class="title">
                    PERPUSTAKAAN <br>
                    KABUPATEN SUMBAWA BARAT
                </div>

            </div>

        </div>

        <!-- FORM -->

        <div class="form-box">

            <form action="/dashboard" method="GET">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password">
                </div>

                <div class="button-group">

                    <button type="submit">
                        Login
                    </button>

                    <button type="reset">
                        Reset
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>