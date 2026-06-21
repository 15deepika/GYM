<?php
require_once __DIR__ . '/../includes/auth.php';

if (is_admin_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login_admin($username, $password)) {
        redirect('dashboard.php');
    }

    $error = 'Invalid username or password.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login - Zym Fitness</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="login-page">
  <form class="login-box" method="post">
    <h1>Zym Fitness</h1>
    <p class="text-secondary mb-4">Admin Panel</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <label class="form-label">Username</label>
    <input class="form-control mb-3" name="username" value="admin" required>
    <label class="form-label">Password</label>
    <input class="form-control mb-3" name="password" type="password" placeholder="admin123" required>
    <button class="btn btn-warning w-100 fw-semibold">Login</button>
    <p class="small text-secondary mt-3 mb-0">Default: admin / admin123</p>
  </form>
</body>
</html>
