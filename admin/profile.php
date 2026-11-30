<?php
/**
 * CaptSri - Admin Profile
 */
require_once '../includes/auth.php';
require_once '../includes/functions.php';
startSecureSession();
Auth::require2FA();

$user = Auth::user();
$pdo  = getDB();
$pageTitle = 'Profile Settings';

$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
$stmt->execute([$user['id']]);
$userFull = $stmt->fetch();

$message = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $action = $_POST['action'] ?? 'update_profile';

        if ($action === 'update_profile') {
            $fullName = trim($_POST['full_name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            if (!$fullName || !$email) {
                $error = 'Name and email are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Invalid email address.';
            } else {
                $pdo->prepare("UPDATE admin_users SET full_name = ?, email = ? WHERE id = ?")
                    ->execute([$fullName, $email, $user['id']]);
                $_SESSION['admin_full_name'] = $fullName;
                $message = 'Profile updated successfully.';
                $stmt->execute([$user['id']]);
                $userFull = $stmt->fetch();
            }
        } elseif ($action === 'change_password') {
            $current = $_POST['current_password'] ?? '';
            $new     = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            if (!password_verify($current, $userFull['password_hash'])) {
                $error = 'Current password is incorrect.';
            } elseif (strlen($new) < 8) {
                $error = 'New password must be at least 8 characters.';
            } elseif ($new !== $confirm) {
                $error = 'Passwords do not match.';
            } else {
                $hash = password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]);
                $pdo->prepare("UPDATE admin_users SET password_hash = ? WHERE id = ?")->execute([$hash, $user['id']]);
                $message = 'Password changed successfully.';
                auditLog('password_change');
            }
        }
    }
}

require_once 'includes/admin-header.php';
?>

<div style="max-width:700px;display:grid;gap:1.5rem;">

  <?php if ($message): ?>
    <div class="alert alert-success">✓ <?= clean($message) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error">✗ <?= clean($error) ?></div>
  <?php endif; ?>

  <!-- Profile Info -->
  <div class="admin-card">
    <div class="admin-card-header"><h3>Profile Information</h3></div>
    <div class="admin-card-body">
      <form method="post">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="update_profile">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= clean($userFull['full_name']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" value="<?= clean($userFull['username']) ?>" disabled style="opacity:.6;cursor:not-allowed;">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" value="<?= clean($userFull['email']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <input type="text" class="form-control" value="<?= clean(ucfirst(str_replace('_', ' ', $userFull['role']))) ?>" disabled style="opacity:.6;cursor:not-allowed;">
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </form>
    </div>
  </div>

  <!-- Change Password -->
  <div class="admin-card">
    <div class="admin-card-header"><h3>Change Password</h3></div>
    <div class="admin-card-body">
      <form method="post">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="change_password">
        <div class="form-group">
          <label class="form-label">Current Password</label>
          <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
        </div>
        <div class="form-group">
          <label class="form-label">New Password</label>
          <input type="password" name="new_password" class="form-control" required minlength="8" autocomplete="new-password">
        </div>
        <div class="form-group">
          <label class="form-label">Confirm New Password</label>
          <input type="password" name="confirm_password" class="form-control" required minlength="8" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary">Change Password</button>
      </form>
    </div>
  </div>

  <!-- Activity -->
  <div class="admin-card">
    <div class="admin-card-header"><h3>Account Activity</h3></div>
    <div class="admin-card-body">
      <div style="display:grid;gap:.75rem;font-size:.875rem;">
        <div style="display:flex;justify-content:space-between;padding:.75rem;background:#f8f9fc;border-radius:8px;">
          <span style="color:#6b7280;">Last Login</span>
          <span style="font-weight:500;"><?= $userFull['last_login'] ? formatDate($userFull['last_login'], 'M j, Y g:i A') : 'N/A' ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:.75rem;background:#f8f9fc;border-radius:8px;">
          <span style="color:#6b7280;">Last Login IP</span>
          <span style="font-weight:500;"><?= clean($userFull['last_login_ip'] ?? 'N/A') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:.75rem;background:#f8f9fc;border-radius:8px;">
          <span style="color:#6b7280;">2FA Status</span>
          <span class="badge <?= $userFull['totp_enabled'] ? 'badge-success' : 'badge-warning' ?>">
            <?= $userFull['totp_enabled'] ? 'Enabled' : 'Disabled' ?>
          </span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:.75rem;background:#f8f9fc;border-radius:8px;">
          <span style="color:#6b7280;">Member Since</span>
          <span style="font-weight:500;"><?= formatDate($userFull['created_at']) ?></span>
        </div>
      </div>
    </div>
  </div>

</div>

<?php require_once 'includes/admin-footer.php'; ?>
