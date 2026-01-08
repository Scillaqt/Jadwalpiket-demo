<?php
session_start();

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // ADMIN
    if ($username === 'Wandi' && $password === 'Admin123') {
        $_SESSION['login'] = true;
        $_SESSION['role']  = 'admin';
        header("Location: input.php");
        exit;
    } 
    // USER
    else {
        $_SESSION['login'] = true;
        $_SESSION['role']  = 'user';
        header("Location: input.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Login Absensi</title>
<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:#0b0f19;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:#e5e7eb;
}
.card{
    background:#111827;
    padding:35px;
    width:360px;
    border-radius:12px;
    box-shadow:0 25px 75px rgba(40, 0, 216, 0.7);
}
h2{text-align:center;margin-bottom:25px;font-weight:500;}
input{
    width:100%;
    box-sizing:border-box;
    padding:12px;
    margin-top:12px;
    background:#0b0f19;
    border:1px solid #1f2933;
    color:#e5e7eb;
    border-radius:6px;
}
button{
    width:100%;
    margin-top:20px;
    padding:12px;
    background:#1f2933;
    border:1px solid #374151;
    color:#e5e7eb;
    border-radius:8px;
    cursor:pointer;
}
.error{
    color:#f87171;
    text-align:center;
    margin-top:10px;
}
.field{
    position:relative;
}
.toggle{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#9ca3af;
}
small{
    display:block;
    margin-top:6px;
    font-size:12px;
}
.field input{
    padding-right:40px;
}

</style>
</head>

<body>
<div class="card">
    <h2>Login Absensi</h2>

    <form method="post">
        <div class="field">
        <input type="text" name="username" required>
        <input type="password" id="password" name="password" required>
        <button name="login">Masuk</button>
        <small id="info"></small>
        </div>
    </form>
</div>
</body>
</html>
