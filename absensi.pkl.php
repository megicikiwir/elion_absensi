<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Absensi</title>
</head>
<body>

<nav class="navbar">
    <div class="hamburger">&#9776;</div>
    <div class="menu">
        <a href="index.php">Home</a>
        <a href="pembimbing.php">Pembimbing</a>
        <a href="perusahaan.php">Perusahaan</a>
        <a href="jadwal_pkl.php">Jadwal PKL</a>
        <a href="absensi.php">Absensi</a>
        <a href="divisi.php">Divisi</a>
        <a href="login.php">Admin</a>
    </div>
</nav>

<h2>Absensi</h2>
<table>
    <tr>
        <th>Siswa_id</th>
        <th>Check_in</th>
        <th>Check_out</th>
        <th>Keterangan</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM siswa");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['siswa_id']}</td>
                <td>{$row['check_in']}</td>
                <td>{$row['check_out']}</td>
                <td>{$row['keterangan']}</td>
              </tr>";
    }
    ?>
</table>

<script src="script.js"></script>
</body>
</html>
