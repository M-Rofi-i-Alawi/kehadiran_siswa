<?php
include "koneksi.php";

$pesan = "";

if (isset($_POST['simpan_siswa'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $sql = "INSERT INTO tabel_siswa (nis, nama, kelas) VALUES ('$nis', '$nama', '$kelas')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $pesan = "✅ Data berhasil disimpan!";
    } else {
        $pesan = "❌ Gagal menyimpan data.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kehadiran Siswa</title>
</head>
<body>

    <form action="" method="POST">
        <table align="center">
            <tr><td colspan='2'><h1>Form Input Siswa</h1></td></tr>
            <tr><td>NIS:</td><td><input type="text" name="nis" required></td></tr>
            <tr><td>Nama:</td><td><input type="text" name="nama" required></td></tr>
            <tr><td>Kelas:</td><td><input type="text" name="kelas" required></td></tr>
            <tr><td></td><td><input type="submit" name="simpan_siswa" value="Kirim"></td></tr>
        </table>
    </form><br>

    <!-- Pesan Berhasil / Gagal -->
    <?php if (!empty($pesan)) : ?>
        <p style="text-align:center; color: <?= strpos($pesan, '✅') !== false ? 'green' : 'red' ?>;">
            <?= $pesan ?>
        </p>
    <?php endif; ?>

    <div style="text-align:center; margin-top:20px;">
        <a href="../kehadiran/kehadiran.php">Form kehadiran siswa</a>
    </div>

</body>
</html>
