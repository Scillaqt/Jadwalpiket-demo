<?php
include 'koneksi.php';
include 'auth.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: input.php");
    exit;
}

// ambil filter
$hari  = isset($_GET['hari']) ? $_GET['hari'] : '';
$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';

// query dasar
$query = "SELECT * FROM absensi WHERE 1 ORDER BY nomer ASC";


// filter hari
if ($hari != '') {
    $query .= " AND hari='$hari'";
}

// filter kelas
if ($kelas != '') {
    $query .= " AND kelas='$kelas'";
}

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Absensi</title>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #0b0f19;
    color: #e5e7eb;
}

.container {
    width: 92%;
    margin: 40px auto;
    background: #111827;
    padding: 25px;
    border-radius: 12px;
}

h2 {
    font-weight: 500;
}

.filter {
    margin-bottom: 18px;
}

select, button {
    padding: 8px;
    background: #0b0f19;
    color: #e5e7eb;
    border: 1px solid #1f2933;
    border-radius: 6px;
}

button {
    background: #1f2933;
    border: 1px solid #374151;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th {
    padding: 12px;
    font-weight: 500;
    border-bottom: 1px solid #1f2933;
    color: #9ca3af;
}

td {
    padding: 10px;
    border-bottom: 1px solid #1f2933;
}

tr:hover {
    background: #0b0f19;
}

.btn {
    padding: 6px 12px;
    background: #1f2933;
    border: 1px solid #374151;
    border-radius: 6px;
    color: #e5e7eb;
    text-decoration: none;
    margin-right: 6px;
}

.danger {
    background: #2a0f14;
    border-color: #3f1d24;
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
table th, table td{
    text-align: center;
    vertical-align: middle;
}

</style>
</head>

<body>
    <div class="topbar">
    <span>Absensi</span>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
<h2>Data Absensi</h2>

<!-- FILTER -->
<form method="get" class="filter">
    Hari:
    <select name="hari">
        <option value="">Semua</option>
        <option <?=($hari=='Senin')?'selected':''?>>Senin</option>
        <option <?=($hari=='Selasa')?'selected':''?>>Selasa</option>
        <option <?=($hari=='Rabu')?'selected':''?>>Rabu</option>
        <option <?=($hari=='Kamis')?'selected':''?>>Kamis</option>
        <option <?=($hari=='Jumat')?'selected':''?>>Jumat</option>
    </select>

    Kelas:
    <select name="kelas">
        <option value="">Semua</option>
        <option <?=($kelas=='X RPL 1')?'selected':''?>>X RPL 1</option>
        <option <?=($kelas=='X RPL 2')?'selected':''?>>X RPL 2</option>
        <option <?=($kelas=='XI TKJ 1')?'selected':''?>>XI TKJ 1</option>
        <option <?=($kelas=='XI TKJ 2')?'selected':''?>>XI TKJ 2</option>
    </select>

    <button>Filter</button>
</form>

<!-- TOMBOL -->
<a href="export_excel.php?hari=<?=$hari?>&kelas=<?=$kelas?>" class="btn export">Export Excel</a>
<a href="export_pdf.php?hari=<?=$hari?>&kelas=<?=$kelas?>" class="btn export">Export PDF</a>
<a href="input.php" class="btn export">+ Input</a>

<br><br>

<table border="1">
<tr>
    <th style="width:70px;">Nomer</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Hari</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $d['nomer'] ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['kelas'] ?></td>
    <td><?= $d['hari'] ?></td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>
