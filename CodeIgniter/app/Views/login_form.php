<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Silakan Login</h1>
    <?php if (session()->getFlashdata('msg')): ?>
        <p style="color:red;"><?= session()->getFlashdata('msg') ?></p>
    <?php endif; ?>
    <form action="/login/auth" method="post">
        <?= csrf_field() ?>
        <label>Username</label><br>
        <input type="text" name="username" placeholder="Username" required><br>
        <label>Password</label><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>