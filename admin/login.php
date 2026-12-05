<?php
require '../config.php'; require '../functions.php';
if (isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$user]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama'];
        header('Location: index.php'); exit;
    }
    set_flash('error', 'Username atau password salah.');
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin - <?= e(SITE_NAME) ?></title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><main class="container" style="max-width:420px;padding-top:60px">
<h1>Login Admin</h1>
<?php if ($m = flash('error')): ?><div class="alert alert-error"><?= e($m) ?></div><?php endif; ?>
<p class="muted">Default: <code>admin</code> / <code>admin123</code> — ganti password setelah login pertama di database.</p>
<form method="post" class="form-card">
  <label>Username</label><input type="text" name="username" required autofocus>
  <label>Password</label><input type="password" name="password" required>
  <button class="btn btn-primary btn-lg" type="submit">Masuk</button>
</form>
<p><a href="../index.php">&larr; Kembali ke website</a></p>
</main></body></html>
