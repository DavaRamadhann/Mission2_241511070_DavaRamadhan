<h2>Data Mahasiswa</h2>
<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Umur</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($mahasiswa as $mhs): ?>
        <tr>
            <td><?= esc($mhs['nim']) ?></td>
            <td><?= esc($mhs['nama']) ?></td>
            <td><?= esc($mhs['umur']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>