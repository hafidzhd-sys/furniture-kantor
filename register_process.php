<?php
include 'config.php';

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$password = md5($_POST['password']);

$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($cek) > 0){
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Gagal</title>

    <style>
        body{
            margin:0;
            font-family:Poppins,sans-serif;
            background:linear-gradient(135deg,#ffeded,#ffd6d6);
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .box{
            background:white;
            padding:40px;
            border-radius:25px;
            text-align:center;
            width:350px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
            animation:fade 0.5s ease;
        }

        .icon{
            font-size:70px;
            color:#e74c3c;
        }

        h2{
            color:#e74c3c;
        }

        p{
            color:#666;
        }

        a{
            display:inline-block;
            margin-top:20px;
            padding:12px 25px;
            background:#e74c3c;
            color:white;
            text-decoration:none;
            border-radius:12px;
            font-weight:bold;
        }

        @keyframes fade{
            from{
                opacity:0;
                transform:translateY(20px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }
    </style>
</head>
<body>

<div class="box">
    <div class="icon">✖</div>
    <h2>Register Gagal</h2>
    <p>Username sudah digunakan.</p>

    <a href="register.php">
        Kembali
    </a>
</div>

</body>
</html>

<?php
}else{

    mysqli_query($conn,"INSERT INTO users(fullname,username,password,role)
    VALUES('$fullname','$username','$password','user')");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Berhasil</title>

    <style>
        body{
            margin:0;
            font-family:Poppins,sans-serif;
            background:linear-gradient(135deg,#e8fff1,#d2ffe4);
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .success-box{
            background:white;
            padding:45px;
            border-radius:30px;
            text-align:center;
            width:380px;
            box-shadow:0 15px 40px rgba(0,0,0,0.12);
            animation:fadeIn 0.6s ease;
        }

        .check{
            width:100px;
            height:100px;
            background:#27AE60;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:auto;
            font-size:55px;
            color:white;
        }

        h1{
            margin-top:25px;
            color:#27AE60;
        }

        p{
            color:#666;
            line-height:1.7;
        }

        .btn{
            display:inline-block;
            margin-top:25px;
            padding:14px 28px;
            background:#27AE60;
            color:white;
            text-decoration:none;
            border-radius:14px;
            font-weight:bold;
            transition:0.3s;
        }

        .btn:hover{
            background:#219150;
            transform:translateY(-2px);
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(30px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }
    </style>
</head>
<body>

<div class="success-box">

    <div class="check">
        ✔
    </div>

    <h1>Register Berhasil!</h1>

    <p>
        Akun kamu berhasil dibuat.<br>
        Silakan login untuk masuk ke website.
    </p>

    <a href="login.php" class="btn">
        Login Sekarang
    </a>

</div>

</body>
</html>

<?php
}
?>