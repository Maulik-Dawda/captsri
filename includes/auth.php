<?php
/**
 * CaptSri - Admin Authentication Guard
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/totp.php';

startSecureSession();

class Auth {

    public static function check(): bool {
        return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_authenticated']);
    }

    public static function requireAuth(): void {
        if (!self::check()) {
            redirect(SITE_URL . '/admin/login.php');
        }
        // Session timeout check
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
            self::logout();
            redirect(SITE_URL . '/admin/login.php?timeout=1');
        }
        $_SESSION['last_activity'] = time();
    }

    public static function require2FA(): void {
        self::requireAuth();
        if (!empty($_SESSION['admin_2fa_pending'])) {
            redirect(SITE_URL . '/admin/2fa-verify.php');
        }
    }

    public static function login(string $username, string $password): array {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE (username = ? OR email = ?) AND is_active = 1");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
        } catch (Throwable $e) {
            return ['success' => false, 'error' => 'Database connection error. Please check config/database.php or config/local.php.'];
        }

        if (!$user) {
            return ['success' => false, 'error' => 'Invalid credentials.'];
        }

        // Check lockout
        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
            $wait = ceil((strtotime($user['locked_until']) - time()) / 60);
            return ['success' => false, 'error' => "Account locked. Try again in {$wait} minute(s)."];
        }

        if (!password_verify($password, $user['password_hash'])) {
            $pdo->prepare("UPDATE admin_users SET failed_login_count = failed_login_count + 1,
                           locked_until = IF(failed_login_count >= 4, DATE_ADD(NOW(), INTERVAL 15 MINUTE), locked_until)
                           WHERE id = ?")->execute([$user['id']]);
            return ['success' => false, 'error' => 'Invalid credentials.'];
        }

        // Reset fail count
        $pdo->prepare("UPDATE admin_users SET failed_login_count = 0, locked_until = NULL,
                       last_login = NOW(), last_login_ip = ? WHERE id = ?")
            ->execute([getUserIp(), $user['id']]);

        // Start session
        session_regenerate_id(true);
        $_SESSION['admin_id']        = $user['id'];
        $_SESSION['admin_username']  = $user['username'];
        $_SESSION['admin_full_name'] = $user['full_name'];
        $_SESSION['admin_role']      = $user['role'];
        $_SESSION['last_activity']   = time();

        if ($user['totp_enabled'] && $user['totp_verified']) {
            $_SESSION['admin_2fa_pending']    = true;
            $_SESSION['admin_2fa_secret']     = $user['totp_secret'];
            $_SESSION['admin_backup_codes']   = $user['backup_codes'];
            return ['success' => true, 'requires_2fa' => true];
        }

        $_SESSION['admin_authenticated'] = true;
        auditLog('admin_login');
        return ['success' => true, 'requires_2fa' => false];
    }

    public static function verify2FA(string $code): bool {
        if (empty($_SESSION['admin_2fa_pending'])) return false;
        $secret = $_SESSION['admin_2fa_secret'] ?? '';

        // Try TOTP
        if (TOTP::verify($secret, $code)) {
            self::complete2FA();
            return true;
        }

        // Try backup code
        $backupCodes = json_decode($_SESSION['admin_backup_codes'] ?? '[]', true);
        $index = TOTP::verifyBackupCode($code, $backupCodes);
        if ($index !== false) {
            // Invalidate used backup code
            $backupCodes[$index] = '';
            $pdo = getDB();
            $pdo->prepare("UPDATE admin_users SET backup_codes = ? WHERE id = ?")
                ->execute([json_encode($backupCodes), $_SESSION['admin_id']]);
            $_SESSION['admin_backup_codes'] = json_encode($backupCodes);
            self::complete2FA();
            return true;
        }

        return false;
    }

    private static function complete2FA(): void {
        unset($_SESSION['admin_2fa_pending'], $_SESSION['admin_2fa_secret'], $_SESSION['admin_backup_codes']);
        $_SESSION['admin_authenticated'] = true;
        auditLog('admin_2fa_success');
    }

    public static function logout(): void {
        auditLog('admin_logout');
        session_unset();
        session_destroy();
    }

    public static function user(): ?array {
        if (!self::check()) return null;
        return [
            'id'        => $_SESSION['admin_id'],
            'username'  => $_SESSION['admin_username'],
            'full_name' => $_SESSION['admin_full_name'],
            'role'      => $_SESSION['admin_role'],
        ];
    }

    public static function isSuperAdmin(): bool {
        return ($_SESSION['admin_role'] ?? '') === 'super_admin';
    }
}
