<?php
/**
 * CaptSri - Admin Profile & 2FA Setup
 */
require_once '../includes/auth.php';
require_once '../includes/totp.php';
require_once '../includes/functions.php';

startSecureSession();
Auth::require2FA();

$user = Auth::user();
$pdo  = getDB();
$pageTitle = '2FA Setup';

// Fetch full user record
$userFull = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?")->execute([$user['id']]) ? null : null;
$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
$stmt->execute([$user['id']]);
$userFull = $stmt->fetch();

$message = '';
$error   = '';
$backupCodes = [];

// --- Handle POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'generate_secret') {
            // Generate new secret and store temporarily in session
            $_SESSION['totp_pending_secret'] = TOTP::generateSecret();
            redirect(SITE_URL . '/admin/2fa-setup.php?setup=1');

        } elseif ($action === 'verify_and_enable') {
            $secret = $_SESSION['totp_pending_secret'] ?? '';
            $code   = trim($_POST['totp_code'] ?? '');
            if ($secret && TOTP::verify($secret, $code)) {
                $rawBackup    = TOTP::generateBackupCodes(8);
                $hashedBackup = TOTP::hashBackupCodes($rawBackup);
                $pdo->prepare("UPDATE admin_users SET totp_secret = ?, totp_enabled = 1, totp_verified = 1, backup_codes = ? WHERE id = ?")
                    ->execute([$secret, json_encode($hashedBackup), $user['id']]);
                unset($_SESSION['totp_pending_secret']);
                $backupCodes = $rawBackup;
                $message = 'Two-factor authentication has been enabled!';
                // Re-fetch user
                $stmt->execute([$user['id']]);
                $userFull = $stmt->fetch();
            } else {
                $error = 'Invalid verification code. Please try again.';
            }

        } elseif ($action === 'disable_2fa') {
            $password = $_POST['confirm_password'] ?? '';
            if (password_verify($password, $userFull['password_hash'])) {
                $pdo->prepare("UPDATE admin_users SET totp_secret = NULL, totp_enabled = 0, totp_verified = 0, backup_codes = NULL WHERE id = ?")
                    ->execute([$user['id']]);
                $message = 'Two-factor authentication has been disabled.';
                $stmt->execute([$user['id']]);
                $userFull = $stmt->fetch();
            } else {
                $error = 'Incorrect password.';
            }

        } elseif ($action === 'regenerate_backup') {
            $password = $_POST['confirm_password'] ?? '';
            if (password_verify($password, $userFull['password_hash'])) {
                $rawBackup    = TOTP::generateBackupCodes(8);
                $hashedBackup = TOTP::hashBackupCodes($rawBackup);
                $pdo->prepare("UPDATE admin_users SET backup_codes = ? WHERE id = ?")->execute([json_encode($hashedBackup), $user['id']]);
                $backupCodes = $rawBackup;
                $message = 'Backup codes regenerated. Save them now!';
            } else {
                $error = 'Incorrect password.';
            }
        }
    }
}

$pendingSecret  = $_SESSION['totp_pending_secret'] ?? '';
$isSetupMode    = !empty($_GET['setup']) && $pendingSecret;
$is2FAEnabled   = !empty($userFull['totp_enabled']) && !empty($userFull['totp_verified']);

require_once 'includes/admin-header.php';
?>

<div style="max-width:700px;">

  <?php if ($message): ?>
    <div class="alert alert-success">✓ <?= clean($message) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error">✗ <?= clean($error) ?></div>
  <?php endif; ?>

  <!-- Status Card -->
  <div class="admin-card" style="margin-bottom:1.5rem;">
    <div class="admin-card-header">
      <h3>Two-Factor Authentication (2FA)</h3>
      <span class="badge <?= $is2FAEnabled ? 'badge-success' : 'badge-warning' ?>">
        <?= $is2FAEnabled ? '✓ Enabled' : '✗ Disabled' ?>
      </span>
    </div>
    <div class="admin-card-body">
      <p style="font-size:.9rem;color:#5a6478;margin-bottom:1.5rem;">
        Two-factor authentication adds an extra layer of security to your admin account.
        When enabled, you'll need to enter a code from your authenticator app in addition to your password.
        Compatible with <strong>Google Authenticator</strong> and <strong>Microsoft Authenticator</strong>.
      </p>

      <?php if (!$is2FAEnabled && !$isSetupMode): ?>
        <!-- Enable 2FA -->
        <form method="post">
          <?= csrfField() ?>
          <input type="hidden" name="action" value="generate_secret">
          <button type="submit" class="btn btn-primary">
            🔐 Enable Two-Factor Authentication
          </button>
        </form>

      <?php elseif ($isSetupMode): ?>
        <!-- Setup: Show QR code -->
        <div style="text-align:center;margin-bottom:2rem;">
          <h4 style="margin-bottom:0.5rem;">Scan this QR Code</h4>
          <p style="font-size:.85rem;color:#6b7280;margin-bottom:1.25rem;">
            Open your authenticator app and scan the QR code below.
          </p>
          <img src="<?= htmlspecialchars(TOTP::getQRCodeUrl($userFull['email'], $pendingSecret)) ?>"
               alt="QR Code for 2FA setup"
               style="border:4px solid #f0f2f7;border-radius:12px;width:200px;height:200px;">
          
          <div style="margin:1.25rem 0;padding:1rem;background:#f0f2f7;border-radius:8px;font-family:monospace;font-size:.9rem;letter-spacing:.1em;color:#301A4B;">
            <?= htmlspecialchars($pendingSecret) ?>
          </div>
          <p style="font-size:.8rem;color:#9ba3af;">
            Can't scan? Enter the key above manually in your authenticator app.
          </p>
        </div>

        <!-- Verify code form -->
        <form method="post">
          <?= csrfField() ?>
          <input type="hidden" name="action" value="verify_and_enable">
          <div class="form-group">
            <label class="form-label">Enter the 6-digit code from your app</label>
            <input type="text" name="totp_code" class="form-control" placeholder="000000" maxlength="6" pattern="\d{6}" required autocomplete="one-time-code" inputmode="numeric" style="letter-spacing:.2em;font-size:1.3rem;text-align:center;">
          </div>
          <div style="display:flex;gap:1rem;">
            <button type="submit" class="btn btn-primary">✓ Verify &amp; Enable</button>
            <a href="<?= SITE_URL ?>/admin/2fa-setup.php" class="btn btn-outline">Cancel</a>
          </div>
        </form>

      <?php elseif ($is2FAEnabled): ?>
        <!-- Already enabled -->
        <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem;">
          <span style="color:#059669;font-size:.9rem;">✓ Your account is protected with 2FA</span>
        </div>

        <?php if ($backupCodes): ?>
          <!-- Show newly generated backup codes -->
          <div style="background:#fef3c7;border:1px solid #fcd34d;border-radius:12px;padding:1.5rem;margin-bottom:1.5rem;">
            <h4 style="margin-bottom:0.5rem;color:#92400e;">⚠ Save These Backup Codes</h4>
            <p style="font-size:.85rem;color:#78350f;margin-bottom:1rem;">Each code can only be used once. Store them in a safe place.</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;">
              <?php foreach ($backupCodes as $bc): ?>
                <code style="background:#fff;padding:.4rem .75rem;border-radius:6px;font-size:.9rem;font-family:monospace;"><?= clean($bc) ?></code>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Regenerate backup codes -->
        <div class="admin-card" style="margin-bottom:1rem;">
          <div class="admin-card-header"><h3 style="font-size:.95rem;">Regenerate Backup Codes</h3></div>
          <div class="admin-card-body">
            <form method="post">
              <?= csrfField() ?>
              <input type="hidden" name="action" value="regenerate_backup">
              <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required placeholder="Your current password">
              </div>
              <button type="submit" class="btn btn-secondary btn-sm">Regenerate Codes</button>
            </form>
          </div>
        </div>

        <!-- Disable 2FA -->
        <div class="admin-card">
          <div class="admin-card-header"><h3 style="font-size:.95rem;color:#ef4444;">Disable 2FA</h3></div>
          <div class="admin-card-body">
            <form method="post">
              <?= csrfField() ?>
              <input type="hidden" name="action" value="disable_2fa">
              <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required placeholder="Your current password">
              </div>
              <button type="submit" class="btn" style="background:#ef4444;color:#fff;border-color:#ef4444;" onclick="return confirm('Are you sure? This will disable 2FA protection.')">
                Disable Two-Factor Authentication
              </button>
            </form>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Info Card -->
  <div class="admin-card">
    <div class="admin-card-body">
      <h4 style="margin-bottom:1rem;">Compatible Authenticator Apps</h4>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div style="display:flex;align-items:center;gap:.75rem;padding:1rem;background:#f8f9fc;border-radius:10px;">
          <span style="font-size:1.5rem;">📱</span>
          <div>
            <div style="font-weight:600;font-size:.9rem;">Google Authenticator</div>
            <div style="font-size:.75rem;color:#9ba3af;">Android & iOS</div>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:.75rem;padding:1rem;background:#f8f9fc;border-radius:10px;">
          <span style="font-size:1.5rem;">🔵</span>
          <div>
            <div style="font-weight:600;font-size:.9rem;">Microsoft Authenticator</div>
            <div style="font-size:.75rem;color:#9ba3af;">Android & iOS</div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<?php require_once 'includes/admin-footer.php'; ?>
