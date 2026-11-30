<?php
/**
 * CaptSri - Admin Login Page
 */
require_once '../includes/auth.php';

if (Auth::check()) {
    redirect(SITE_URL . '/admin/dashboard.php');
}

$error = '';
if (isset($_GET['timeout'])) {
    $error = 'Your session expired due to inactivity. Please log in again.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $result   = Auth::login($username, $password);

        if ($result['success']) {
            if (!empty($result['requires_2fa'])) {
                redirect(SITE_URL . '/admin/2fa-verify.php');
            }
            redirect(SITE_URL . '/admin/dashboard.php');
        } else {
            $error = $result['error'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | CaptSri</title>
  <link rel="icon" href="<?= SITE_URL ?>/images/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css?v=2.3">
</head>
<body class="login-page">

  <div class="login-box">
    <div class="login-logo">
      <div class="icon">CS</div>
      <h2>CaptSri Admin</h2>
      <p>Sign in to manage articles &amp; inquiries</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error">✗ <?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label">Username or Email</label>
        <input type="text" name="username" class="form-control" required autofocus placeholder="admin">
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-primary btn-lg" style="margin-top:.5rem;">Sign In</button>
    </form>

    <div style="text-align:center;margin-top:1.5rem;font-size:.82rem;">
      <a href="<?= SITE_URL ?>" style="color:var(--gray-400);">&larr; Back to Website</a>
    </div>
  </div>

</body>
</html>
