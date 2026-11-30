<?php
/**
 * CaptSri - Admin Blog Posts List
 */
require_once '../includes/auth.php';
Auth::require2FA();

$pdo = getDB();
$pageTitle = 'All Blog Posts';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM blog_posts WHERE id = ?")->execute([$id]);
        auditLog('delete_post', 'blog_posts', $id);
        setFlash('success', 'Article deleted.');
    }
    redirect(SITE_URL . '/admin/posts.php');
}

$statusFilter = $_GET['status'] ?? '';
$search       = trim($_GET['q'] ?? '');
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 15;
$offset       = ($page - 1) * $perPage;

$where  = '1=1';
$params = [];
if (in_array($statusFilter, ['draft', 'published', 'archived'])) {
    $where .= ' AND p.status = ?';
    $params[] = $statusFilter;
}
if ($search !== '') {
    $where .= ' AND (p.title LIKE ? OR p.excerpt LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts p WHERE $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name, u.full_name AS author_name
    FROM blog_posts p
    LEFT JOIN blog_categories c ON c.id = p.category_id
    LEFT JOIN admin_users u ON u.id = p.author_id
    WHERE $where
    ORDER BY p.created_at DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$posts = $stmt->fetchAll();

require_once 'includes/admin-header.php';
?>

<div class="admin-card">
  <div class="admin-card-header" style="flex-wrap:wrap;gap:1rem;">
    <form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
      <input type="text" name="q" value="<?= clean($search) ?>" placeholder="Search articles..." class="form-control" style="width:220px;padding:.5rem .8rem;">
      <select name="status" class="form-control" style="width:150px;padding:.5rem .8rem;">
        <option value="">All Status</option>
        <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Published</option>
        <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
        <option value="archived" <?= $statusFilter === 'archived' ? 'selected' : '' ?>>Archived</option>
      </select>
      <button type="submit" class="btn btn-outline btn-sm">Filter</button>
    </form>
    <a href="<?= SITE_URL ?>/admin/post-edit.php" class="btn btn-primary btn-sm">+ New Article</a>
  </div>

  <div style="overflow-x:auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Title</th>
          <th>Category</th>
          <th>Status</th>
          <th>Published</th>
          <th>Views</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($posts)): ?>
          <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:var(--gray-400);">No articles found.</td></tr>
        <?php else: ?>
          <?php foreach ($posts as $post): ?>
            <tr>
              <td>
                <strong><?= clean($post['title']) ?></strong>
                <?php if ($post['is_featured']): ?>
                  <span class="badge badge-primary" style="margin-left:.4rem;">Featured</span>
                <?php endif; ?>
              </td>
              <td><?= clean($post['category_name'] ?? '—') ?></td>
              <td>
                <span class="badge <?= $post['status'] === 'published' ? 'badge-success' : ($post['status'] === 'draft' ? 'badge-warning' : 'badge-secondary') ?>">
                  <?= clean(ucfirst($post['status'])) ?>
                </span>
              </td>
              <td><?= $post['published_at'] ? formatDate($post['published_at'], 'M j, Y') : '—' ?></td>
              <td><?= (int)$post['view_count'] ?></td>
              <td>
                <div style="display:flex;gap:.5rem;">
                  <a href="<?= SITE_URL ?>/admin/post-edit.php?id=<?= $post['id'] ?>" class="btn btn-outline btn-sm" style="padding:.35rem .7rem;">Edit</a>
                  <?php if ($post['status'] === 'published'): ?>
                    <a href="<?= SITE_URL ?>/pages/blog-detail.php?slug=<?= urlencode($post['slug']) ?>" target="_blank" class="btn btn-secondary btn-sm" style="padding:.35rem .7rem;">View</a>
                  <?php endif; ?>
                  <form method="POST" onsubmit="return confirm('Delete this article permanently?');" style="display:inline;">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                    <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border-color:#fca5a5;padding:.35rem .7rem;">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <div style="padding:1rem 1.5rem;display:flex;gap:.5rem;justify-content:center;border-top:1px solid var(--gray-100);">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&status=<?= urlencode($statusFilter) ?>&q=<?= urlencode($search) ?>"
           class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-outline' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
