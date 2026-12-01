<?php
session_start();
require_once '../config/db.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$username'");
    $admin = mysqli_fetch_assoc($res);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_user'] = $admin['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | Kenangan Senja</title>
    <style>
        body { font-family: sans-serif; background: #0a0a0a; color: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #1c1c1c; padding: 2rem; border-radius: 12px; border: 1px solid #c59b67; width: 320px; }
        h2 { color: #c59b67; margin-top: 0; text-align: center; }
        input { width: 100%; padding: 10px; margin: 8px 0 16px; background: #141414; border: 1px solid #444; color: #fff; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #c59b67; color: #000; font-weight: bold; border: none; border-radius: 6px; cursor: pointer; }
        .err { color: #ff6b6b; font-size: 0.9rem; margin-bottom: 10px; text-align: center; }
    </style>
</head>
<body>
    <form class="box" method="POST">
        <h2>Admin Kenangan Senja</h2>
        <?php if ($error): ?><div class="err"><?= $error ?></div><?php endif; ?>
        <label>Username</label>
        <input type="text" name="username" required placeholder="admin">
        <label>Password</label>
        <input type="password" name="password" required placeholder="admin123">
        <button type="submit">Masuk</button>
    </form>
</body>
</html>