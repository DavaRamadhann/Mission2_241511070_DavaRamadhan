<?php

$data_mahasiswa = [
    ["nama" => "Andi", "nim" => "12345", "jurusan" => "Teknik Informatika"],
    ["nama" => "Budi", "nim" => "12346", "jurusan" => "Sistem Informasi"],
    ["nama" => "Citra", "nim" => "12347", "jurusan" => "Teknik Komputer"],
    ["nama" => "Dewi", "nim" => "12348", "jurusan" => "Teknik Informatika"]
];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

    <h1>Tabel Data Mahasiswa</h1>
    
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
        </tr>

        <?php 
        $nomor = 1;
        foreach ($data_mahasiswa as $mahasiswa) { 
        ?>
            <tr>
                <td><?php echo $nomor++; ?></td>
                <td><?php echo $mahasiswa["nama"]; ?></td>
                <td><?php echo $mahasiswa["nim"]; ?></td>
                <td><?php echo $mahasiswa["jurusan"]; ?></td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>