<?php
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_tambah.php"); 
    exit;
}
$nim = trim($_POST["nim"]);
$email = trim($_POST["email"]);
if ($nim == "" || $email == "") {
    die("Semua kolom wajib diisi. <a href='form_tambah.php'>Kembali</a>");
}
$sql = "UPDATE mahasiswa SET email=? WHERE nim=?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ss", $email, $nim);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo "Email berhasil diperbaharui!";
    } else {
        echo "NIM tidak ditemukan atau email tidak berubah.";   
    }
} else {
    echo "Gagal memperbaharui email.";
}

echo " <a href='form_tambah.php'>Kembali</a>";
?>