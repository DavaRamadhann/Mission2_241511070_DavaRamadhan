<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
</head>
<body>
    <h1>Detail Mahasiswa</h1>
    <p>NIM: <?= esc($mahasiswa['nim']) ?></p>
    <p>Nama: <?= esc($mahasiswa['nama']) ?></p>
    <p>Umur: <?= esc($mahasiswa['umur']) ?></p>
    <a href="/mahasiswa">Kembali ke daftar</a>
</body>
</html>