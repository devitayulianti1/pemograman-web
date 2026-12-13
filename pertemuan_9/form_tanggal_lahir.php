<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Tanggal Lahir</title>
    </head>
    <body>
        <h2>Tambah Tanggal Lahir Mahasiswa</h2>
        <form action="proses_tanggal_lahir.php" method="POST">
            <p> NIM : <input type="text" name="nim" required>
            </p>
            <p> Tanggal Lahir : <input type="date" name="tanggal_lahir" required>
            </p>
            <button type="submit">Simpan</button>
        </form>
</body>
</html>