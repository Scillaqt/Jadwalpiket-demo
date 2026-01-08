<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';
include 'auth.php';

if (isset($_POST['simpan'])) {
    $nomer = $_POST['nomer'];
    $nama  = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $hari  = $_POST['hari'];

    $sql = "INSERT INTO absensi (nomer, nama, kelas, hari)
            VALUES ('$nomer', '$nama', '$kelas', '$hari')";

    if (mysqli_query($conn, $sql)) {
        echo "Data berhasil disimpan <br><br>";
    } else {
        echo "Gagal menyimpan data";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Absensi Siswa</title>
    <style>
        body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #0b0f19;
    color: #e5e7eb;
}

.container {
    width: 420px;
    margin: 80px auto;
    background: #111827;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 25px 50px rgba(0,0,0,.7);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 500;
}

label {
    display: block;
    margin-top: 14px;
    color: #9ca3af;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    background: #0b0f19;
    border: 1px solid #1f2933;
    color: #e5e7eb;
    border-radius: 6px;
}

input:focus, select:focus {
    outline: none;
    border-color: #6b7280;
}

button {
    width: 100%;
    margin-top: 24px;
    padding: 12px;
    background: #1f2933;
    border: 1px solid #374151;
    color: #e5e7eb;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    background: #374151;
}

.link {
    display: block;
    margin-top: 12px;
    text-align: center;
    color: #9ca3af;
    text-decoration: none;
}
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: #111827;
    border-bottom: 1px solid #1f2933;
}

.topbar a {
    color: #9ca3af;
    text-decoration: none;
}

.topbar a:hover {
    color: #e5e7eb;
}

    </style>
</head>

<body>
    <div class="topbar">
    <span>Absensi</span>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Form Absensi</h2>

    <?php if (isset($_POST['simpan'])) { ?>
        <div class="success">Data berhasil disimpan</div>
    <?php } ?>

    <form method="post">
        <label>Nomer</label>
        <input type="number" name="nomer" required>

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Kelas</label>
        <input type="text" name="kelas" required>

        <label>Hari</label>
        <input type="text" name="hari" required>

        <button name="simpan">Simpan</button>
        <a href="absensi.php" style="
    display:block;
    margin-top:10px;
    text-align:center;
    padding:10px;
    background:#2196F3;
    color:white;
    text-decoration:none;
    border-radius:5px;
">
    Lihat Data Absensi
</a>

    </form>
</div>
</body>
</html>
