<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_praktikum");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
$hasil = mysqli_query($koneksi, "SELECT * FROM matakuliah ORDER BY semester ASC, kode_mk ASC");
$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(sks) AS total_sks FROM matakuliah"))['total_sks'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Mata Kuliah</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333333; padding: 6px 10px; text-align: left; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>Daftar Mata Kuliah</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama MK</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($hasil)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['kode_mk']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_mk']) . "</td>";
            echo "<td>" . $row['sks'] . "</td>";
            echo "<td>" . $row['semester'] . "</td>";
            echo "<td>" . $row['jenis'] . "</td>";
            echo "<td>" . htmlspecialchars($row['dosen_pengampu']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <h3>Total SKS: <?= $total ?></h3>
</body>
</html>