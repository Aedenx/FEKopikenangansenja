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
    $name     = trim($_POST['name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $phone === '' || $password === '') {
        $errorMsg = 'Nama, email, no. HP, dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $errorMsg = 'Password minimal 6 karakter.';
    } else {
        $stmtCheck = mysqli_prepare($conn, "SELECT id FROM customers WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmtCheck, "s", $email);
        mysqli_stmt_execute($stmtCheck);
        $resCheck = mysqli_stmt_get_result($stmtCheck);

        if (mysqli_fetch_assoc($resCheck)) {
            $errorMsg = 'Email sudah terdaftar. Silakan masuk menggunakan akun tersebut.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmtInsert = mysqli_prepare(
                $conn,
                "INSERT INTO customers (name, email, phone, default_address, password_hash)
                 VALUES (?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmtInsert, "sssss", $name, $email, $phone, $address, $hash);

            if (mysqli_stmt_execute($stmtInsert)) {
                $newId = mysqli_insert_id($conn);
                $_SESSION['customer_id']      = (int)$newId;
                $_SESSION['customer_name']    = $name;
                $_SESSION['customer_email']   = $email;
                $_SESSION['customer_phone']   = $phone;
                $_SESSION['customer_address'] = $address;
                header('Location: orders.php');
                exit;
            } else {
                $errorMsg = 'Gagal mendaftarkan akun pelanggan.';
            }
            mysqli_stmt_close($stmtInsert);
        }
        mysqli_stmt_close($stmtCheck);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Pelanggan | Kopi Kenangan Senja</title>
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
      max-width: 56rem;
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
      <h2>Daftar <span>Pelanggan</span></h2>
      <p class="auth-subtitle">Buat akun untuk menyimpan data pengiriman dan cek riwayat pesanan.</p>

      <?php if ($errorMsg !== ''): ?>
        <div class="auth-alert-error"><?= htmlspecialchars($errorMsg) ?></div>
      <?php endif; ?>

      <form method="POST" action="register.php">
        <div class="auth-field">
          <label for="reg-name">Nama Lengkap *</label>
          <input type="text" id="reg-name" name="name" required placeholder="Nama lengkap" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="auth-field">
          <label for="reg-email">Email *</label>
          <input type="email" id="reg-email" name="email" required placeholder="nama@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="auth-field">
          <label for="reg-phone">No. WhatsApp / HP *</label>
          <input type="text" id="reg-phone" name="phone" required placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
        <div class="auth-field">
          <label for="reg-address">Alamat Utama (Opsional)</label>
          <input type="text" id="reg-address" name="address" placeholder="Alamat pengiriman default" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
        </div>
        <div class="auth-field">
          <label for="reg-password">Password (min. 6 karakter) *</label>
          <input type="password" id="reg-password" name="password" required minlength="6" placeholder="Buat password">
        </div>
        <button type="submit" class="checkout-button">Daftar Akun</button>
      </form>

      <div class="auth-switch">
        Sudah punya akun? <a href="login.php">Masuk di sini</a>
      </div>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>