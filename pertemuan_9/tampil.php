<?php include "koneksi.php";
$cari = $_GET['cari'] ?? '';

if ($cari != '') {
    $keyword = mysqli_real_escape_string($koneksi, $cari);
    $result = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nama LIKE '%$keyword%' ORDER BY id DESC");
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html><head><title>Data Mahasiswa</title>
<style>
    table{border-collapse:collapse} th,td{border:1px solid #333;padding:6px}
    .btn-edit {
        padding: 2px 4px;
        background-color: #1433d2;
        color: white;
        text-decoration: none;
        border-radius: 3px;
    }
    .btn-edit:hover {
        background-color: #8bc5ff;
    }
    </style>
</head><body>
    <h2>Data Mahasiswa</h2>
    <?php
        if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
        echo "<p>Data berhasil disimpan.</p>";
    }
?>
    <form method="GET" action="tampil.php">
    <input type="text" name="cari" placeholder="Cari nama mahasiswa...">
    <button type="submit">Cari</button>
    </form>
    <table>
        <tr><th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th><th>Email</th><th>Tanggal Lahir</th><th>Aksi</th></tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr><td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row["nim"]); ?></td>
            <td><?php echo htmlspecialchars ($row["nama"]); ?></td>
            <td><?php echo htmlspecialchars ($row["jurusan"]); ?></td>
            <td><?php echo htmlspecialchars ($row["angkatan"]); ?></td>
            <td><?php echo htmlspecialchars ($row["email"]); ?></td>
            <td><?php echo $row["tanggal_lahir"]; ?></td>
            <td><a class="btn-edit" href="form_ubah.php?id=<?php echo $row["id"]; ?>">Edit</a></td>
         <?php } ?>
</table>
<p><a href="form_tambah.php">Tambah data</a></p>
</body></html>
