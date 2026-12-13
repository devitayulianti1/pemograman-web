<?php
include "koneksi.php";
 if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
    header('Location: form_tangggal_lahir.php');
 exit;
 }
 $nim = trim($_POST['nim'] ?? '');
 $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
 if ($nim == '' || $tanggal_lahir == '') {
    die('Semua kolom wajib diisi. <a href="form_tanggal_lahir.php">Kembali</a>');
 }
 $sql = 'UPDATE mahasiswa SET tanggal_lahir = ? WHERE nim = ?';
 $stmt = mysqli_prepare($koneksi, $sql);
 if (!$stmt) {
    die('Query gagal: ' . mysqli_error($koneksi));
    }
 mysqli_stmt_bind_param($stmt, 'ss', $tanggal_lahir, $nim);
 if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo 'Tanggal lahir berhasil diperbaharui!';
    } else {
        echo 'NIM tidak ditemukan atau tanggal lahir tidak berubah.';
    }
 } else {
    echo 'Gagal memperbaharui tanggal lahir.';
 }   
 echo ' <a href="form_tanggal_lahir.php">Kembali</a>';
 mysqli_stmt_close($stmt);

  