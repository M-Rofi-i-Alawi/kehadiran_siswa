<?php
include "../siswa/koneksi.php";

// Proses input siswa
if (isset($_POST['simpan_siswa'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $sql = "INSERT INTO tabel_siswa (nis, nama, kelas) VALUES ('$nis', '$nama', '$kelas')";
    mysqli_query($koneksi, $sql);
}

// Proses input kehadiran
if (isset($_POST['simpan_kehadiran'])) {
    $nis = $_POST['nis'];
    $tanggal_hadir = $_POST['tanggal_hadir'];
    $waktu_hadir = $_POST['waktu_hadir'];

    $tanggal_hadir = date('Y-m-d', strtotime($tanggal_hadir));
    $waktu_hadir = date('H:i:s', strtotime($waktu_hadir));

    $sql = "INSERT INTO tabel_kehadiran (nis, tanggal_hadir, waktu_hadir) 
            VALUES ('$nis', '$tanggal_hadir', '$waktu_hadir')";
    mysqli_query($koneksi, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kehadiran</title>
</head>
<body>
    <h2 style="text-align:center;">Daftar Kehadiran Siswa</h2>
    <table border="1" align="center" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Tanggal Hadir</th>
            <th>Waktu Hadir</th>
            <th>Aksi</th>
            <th>Keterangan</th>
        </tr>

        <?php
        $no = 1;
        $tanggal_hari_ini = date('Y-m-d');
        $siswa = mysqli_query($koneksi, "SELECT * FROM tabel_siswa");
        while ($row = mysqli_fetch_assoc($siswa)) {
            $nis = $row['nis'];

            // Cek kehadiran hari ini
            $cek = mysqli_query($koneksi, "SELECT * FROM tabel_kehadiran 
                                           WHERE nis='$nis' AND tanggal_hadir='$tanggal_hari_ini'");
            $sudah_hadir = mysqli_num_rows($cek) > 0;
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nis'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['kelas'] ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="nis" value="<?= $row['nis'] ?>">
                    <input type="date" name="tanggal_hadir" value="<?= $tanggal_hari_ini ?>" required>
            </td>
            <td>
                <input type="time" name="waktu_hadir" required>
            </td>
            <td>
                <?php if (!$sudah_hadir): ?>
                    <input type="submit" name="simpan_kehadiran" value="Kirim">
                <?php else: ?>
                    <button disabled>✔</button>
                <?php endif; ?>
                </form>
            </td>
            <td style="text-align:center;">
                <?= $sudah_hadir ? '✅ Sudah' : '❌ Belum' ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <div style="text-align:center; margin-top:20px;">
        <a href="../siswa/index.php">Form input siswa</a>
    </div>
</body>
</html>
