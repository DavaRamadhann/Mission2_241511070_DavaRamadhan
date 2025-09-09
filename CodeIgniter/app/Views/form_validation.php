<!DOCTYPE html>
<html>
<head>
    <title>Validasi Form</title>
</head>
<body>
    <h1>Form Pendaftaran Mahasiswa</h1>
    <?php if (isset($validation)): ?>
        <div style="color: red;">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <?= form_open('/form/process') ?>
        <?= csrf_field() ?>
        <label for="nama">Nama:</label><br>
        <input type="text" name="nama" value="<?= set_value('nama') ?>"><br>

        <label for="nim">NIM:</label><br>
        <input type="text" name="nim" value="<?= set_value('nim') ?>"><br>

        <label for="umur">Umur:</label><br>
        <input type="text" name="umur" value="<?= set_value('umur') ?>"><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>