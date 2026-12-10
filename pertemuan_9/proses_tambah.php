<?php
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_tambah.php"); exit;
}
$nim = trim($_POST["nim"]);
$nama = trim($_POST["nama"]);
$jurusan = trim($_POST["jurusan"]);
$angkatan = trim($_POST["angkatan"]);

if ($nim == "" || $nama == "" || $jurusan == "" || $angkatan == 0) {
    die("Semua kolom wajib diisi. <a href='form_tambah.php'>Kembali</a>");
}
$sql = "INSERT INTO mahasiswa (nim, nama, jurusan, angkatan)
    VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sssi", $nim, $nama, $jurusan, $angkatan);

try {
    mysqli_stmt_execute($stmt);
    header("Location: tampil.php?status=sukses"); exit;
} catch (Exception $e) {
    if ($e->getCode() == 1062) {echo "NIM sudah terdaftar. ";}
    else echo "Gagal menyimpan data. "; 
    echo " <a href='form_tambah.php'>Kembali</a>";
}
?>

