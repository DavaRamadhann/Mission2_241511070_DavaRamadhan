<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        .header { background: #007bff; color: #fff; padding: 15px; text-align: center; }
        .menu { background: #f4f4f4; padding: 10px; text-align: center; }
        .menu a { margin: 0 15px; text-decoration: none; color: #333; }
        .content { padding: 20px; min-height: 400px; }
        .footer { background: #333; color: #fff; text-align: center; padding: 10px; position: relative; bottom: 0; width: 100%;}
    </style>
</head>
<body>
    <div class="header">
        <h1>Website Akademik</h1>
    </div>
    <div class="menu">
        <a href="/v2">Home</a>
        <a href="/v2/mahasiswa">Mahasiswa</a>
    </div>
    <div class="content">