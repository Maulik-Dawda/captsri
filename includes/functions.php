<?php
/**
 * CaptSri - Shared Functions & Utilities
 */
require_once __DIR__ . '/../config/database.php';

// ---- Session Management ----
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
}

// ---- CSRF ----
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generateCsrfToken()) . '">';
}

// ---- Sanitization ----
function clean(string $str): string {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function uniqueSlug(string $table, string $baseSlug, ?int $excludeId = null): string {
    $pdo  = getDB();
    $slug = $baseSlug;
    $n    = 0;
    do {
        $check = $slug;
        $q = "SELECT id FROM `$table` WHERE slug = ? " . ($excludeId ? "AND id != $excludeId" : "");
        $stmt = $pdo->prepare($q);
        $stmt->execute([$slug]);
        if ($stmt->fetch()) {
            $n++;
            $slug = $baseSlug . '-' . $n;
        } else {
            break;
        }
    } while (true);
    return $slug;
}

// ---- Date Helpers ----
function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hr ago';
    if ($diff < 2592000) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', strtotime($datetime));
}

function formatDate(string $datetime, string $format = 'F j, Y'): string {
    return date($format, strtotime($datetime));
}

// ---- Image Upload ----
function uploadBlogImage(array $file): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > MAX_FILE_SIZE) return null;

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $finfo   = finfo_open(FILEINFO_MIME_TYPE);
    $mime    = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed)) return null;

    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = uniqid('blog_', true) . '.' . $ext;
    $destDir  = UPLOAD_DIR;
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    $dest = $destDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) return null;
    return $filename;
}

// ---- Reading Time ----
function readingTime(string $content): int {
    $wordCount = str_word_count(strip_tags($content));
    return max(1, (int) round($wordCount / 200));
}

// ---- Flash Messages ----
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = compact('type', 'message');
}

function getFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function displayFlash(): void {
    $flash = getFlash();
    if (!$flash) return;
    $icon = $flash['type'] === 'success' ? '✓' : '✗';
    echo "<div class='alert alert-{$flash['type']}'><span>$icon</span>" . clean($flash['message']) . "</div>";
}

// ---- IP Address ----
function getUserIp(): string {
    $keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = explode(',', $_SERVER[$key])[0];
            if (filter_var(trim($ip), FILTER_VALIDATE_IP)) return trim($ip);
        }
    }
    return '0.0.0.0';
}

// ---- Audit Log ----
function auditLog(string $action, ?string $table = null, ?int $recordId = null, $oldValues = null, $newValues = null): void {
    try {
        $pdo = getDB();
        $pdo->prepare("INSERT INTO audit_log (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)")->execute([
            $_SESSION['admin_id'] ?? null,
            $action, $table, $recordId,
            $oldValues ? json_encode($oldValues) : null,
            $newValues ? json_encode($newValues) : null,
            getUserIp(),
            $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
    } catch (Exception $e) { /* silent */ }
}

// ---- Redirect ----
function redirect(string $url): void {
    header("Location: $url");
    exit;
}

// ---- Asset URL ----
function asset(string $path): string {
    return SITE_URL . '/' . ltrim($path, '/');
}

// ---- Blog Helpers ----
function getLatestPosts(int $limit = 3): array {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.full_name AS author_name
            FROM blog_posts p
            LEFT JOIN blog_categories c ON c.id = p.category_id
            LEFT JOIN admin_users u ON u.id = p.author_id
            WHERE p.status = 'published' AND p.published_at <= NOW()
            ORDER BY p.published_at DESC LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function getCategories(): array {
    try {
        return getDB()->query("SELECT * FROM blog_categories ORDER BY sort_order, name")->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function incrementViewCount(int $postId): void {
    getDB()->prepare("UPDATE blog_posts SET view_count = view_count + 1 WHERE id = ?")->execute([$postId]);
}
