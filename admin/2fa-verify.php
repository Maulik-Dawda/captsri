<?php
/**
 * CaptSri - Admin 2FA Verification Page
 */
require_once '../includes/auth.php';

if (Auth::check()) {
    redirect(SITE_URL . '/admin/dashboard.php');
}
if (empty($_SESSION['admin_2fa_pending'])) {
    redirect(SITE_URL . '/admin/login.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $code = trim($_POST['otp_code'] ?? '');
        if (!$code && !empty($_POST['backup_code'])) {
            $code = trim($_POST['backup_code']);
        }
        if (Auth::verify2FA($code)) {
            redirect(SITE_URL . '/admin/dashboard.php');
        } else {
            $error = 'Invalid authentication code. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Two-Factor Verification | CaptSri Admin</title>
  <link rel="icon" href="<?= SITE_URL ?>/images/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body class="login-page">

  <div class="login-box">
    <div class="login-logo">
      <div class="icon">2FA</div>
      <h2>Two-Factor Verification</h2>
      <p>Enter the 6-digit code from Google or Microsoft Authenticator</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error">✗ <?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" id="otpForm">
      <?= csrfField() ?>
      <input type="hidden" name="otp_code" id="otp_code" value="">

      <div class="otp-inputs">
        <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" autofocus>
        <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]">
        <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]">
        <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]">
        <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]">
        <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]">
      </div>

      <button type="submit" id="otp-submit" class="btn btn-primary btn-lg" disabled>Verify &amp; Continue</button>
    </form>

    <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid var(--gray-200);text-align:center;">
      <button type="button" onclick="document.getElementById('backupBox').style.display='block'" style="background:none;border:none;color:var(--primary-dark);font-size:.82rem;cursor:pointer;font-weight:600;">
        Use a backup recovery code
      </button>

      <form method="POST" action="" id="backupBox" style="display:none;margin-top:1rem;">
        <?= csrfField() ?>
        <div class="form-group">
          <input type="text" name="backup_code" class="form-control" placeholder="XXXXX-XXXXX" style="text-align:center;font-family:monospace;">
        </div>
        <button type="submit" class="btn btn-secondary btn-sm" style="width:100%;justify-content:center;">Verify Backup Code</button>
      </form>

      <div style="margin-top:1rem;">
        <a href="<?= SITE_URL ?>/admin/logout.php" style="color:var(--gray-400);font-size:.8rem;">Cancel &amp; Sign Out</a>
      </div>
    </div>
  </div>

  <script src="<?= SITE_URL ?>/js/main.js"></script>
</body>
</html>
