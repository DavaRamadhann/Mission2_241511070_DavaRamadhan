<!DOCTYPE html>
<html>
<head>
    <title><?= esc($title) ?></title>
</head>
<body>
    <h1>Detail Mahasiswa</h1>
    <ul>
        <li>NIM: <?= esc($mahasiswa['nim']) ?></li>
        <li>Nama: <?= esc($mahasiswa['nama']) ?></li>
        <li>Umur: <?= esc($mahasiswa['umur']) ?></li>
    </ul>
    <a href="/mahasiswa">Kembali ke Daftar Mahasiswa</a>
</body>
</html>