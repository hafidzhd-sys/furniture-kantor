<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body{
            font-family:Poppins,sans-serif;
            background:#f5f7fb;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .login-box{
            background:white;
            width:350px;
            padding:30px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            color:#2A5CAA;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:15px;
            border:1px solid #ddd;
            border-radius:10px;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:20px;
            border:none;
            background:#2A5CAA;
            color:white;
            border-radius:10px;
            cursor:pointer;
            font-weight:bold;
        }

        button:hover{
            background:#1A407A;
        }

        .link{
            text-align:center;
            margin-top:15px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <form action="login_process.php" method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Masuk</button>

    </form>

    <div class="link">
        Belum punya akun?
        <a href="register.php">Daftar</a>
    </div>
</div>

</body>
</html>