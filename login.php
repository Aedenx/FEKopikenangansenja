<?php
require_once 'config/db.php';
require_once 'config/auth.php';

if (currentCustomer()) {
    header('Location: orders.php');
    exit;
}

$activePage = 'login';
$showCartCheckout = false;
$footerRevealClass = '';

$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errorMsg = 'Email dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, email, phone, default_address, password_hash
             FROM customers
             WHERE email = ?
             LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['customer_id']      = (int)$user['id'];
            $_SESSION['customer_name']    = (string)$user['name'];
            $_SESSION['customer_email']   = (string)$user['email'];
            $_SESSION['customer_phone']   = (string)$user['phone'];
            $_SESSION['customer_address'] = (string)($user['default_address'] ?? '');
            header('Location: orders.php');
            exit;
        } else {
            $errorMsg = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk Pelanggan | Kopi Kenangan Senja</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
  <script src="https://unpkg.com/feather-icons"></script>

  <script src="src/app.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .auth-section {
      padding: 8rem 7% 5rem;
      max-width: 52rem;
      margin: 0 auto;
    }
    .auth-card {
      background-color: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: 20px;
      padding: 3.2rem;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.45);
    }
    .auth-card h2 {
      font-size: 2.8rem;
      color: #fff;
      text-align: center;
      margin-bottom: 0.6rem;
    }
    .auth-card h2 span {
      color: var(--primary);
    }
    .auth-subtitle {
      text-align: center;
      color: var(--text-muted);
      font-size: 1.4rem;
      margin-bottom: 2.4rem;
    }
    .auth-field {
      margin-bottom: 1.6rem;
    }
    .auth-field label {
      display: block;
      font-size: 1.3rem;
      color: var(--text-muted);
      margin-bottom: 0.6rem;
    }
    .auth-field input {
      width: 100%;
      padding: 1.2rem 1.4rem;
      border-radius: 10px;
      background-color: var(--bg-card);
      border: 1px solid var(--border-color);
      color: #fff;
      font-size: 1.4rem;
    }
    .auth-field input:focus {
      border-color: var(--primary);
    }
    .auth-alert-error {
      background: rgba(255, 71, 87, 0.12);
      border: 1px solid #ff4757;
      color: #ff8a95;
      padding: 1.2rem 1.5rem;
      border-radius: 10px;
      font-size: 1.35rem;
      margin-bottom: 2rem;
    }
    .auth-switch {
      margin-top: 2rem;
      padding-top: 1.8rem;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      text-align: center;
      font-size: 1.35rem;
      color: var(--text-muted);
    }
    .auth-switch a {
      color: var(--primary);
      font-weight: 600;
    }
    .auth-switch a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body x-data>

  <?php require_once 'partials/header.php'; ?>

  <section class="auth-section">
    <div class="auth-card">
      <h2>Masuk <span>Pelanggan</span></h2>
      <p class="auth-subtitle">Masuk untuk cek riwayat pesanan biji kopi kamu.</p>

      <?php if ($errorMsg !== ''): ?>
        <div class="auth-alert-error"><?= htmlspecialchars($errorMsg) ?></div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="auth-field">
          <label for="login-email">Email</label>
          <input type="email" id="login-email" name="email" required placeholder="nama@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="auth-field">
          <label for="login-password">Password</label>
          <input type="password" id="login-password" name="password" required placeholder="Masukkan password">
        </div>
        <button type="submit" class="checkout-button">Masuk</button>
      </form>

      <div class="auth-switch">
        Belum punya akun pelanggan? <a href="register.php">Daftar di sini</a>
      </div>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>