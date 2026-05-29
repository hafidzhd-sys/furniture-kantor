<?php
session_start();
include 'config.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM users 
WHERE username='$username' 
AND password='$password'");

$data = mysqli_fetch_assoc($query);

if($data){

    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    $_SESSION['fullname'] = $data['fullname'];
    $_SESSION['role'] = $data['role'];

    header("Location: index.php");

}else{

    echo "
    <script>
        alert('Username atau Password salah!');
        window.location='login.php';
    </script>
    ";

}
?>