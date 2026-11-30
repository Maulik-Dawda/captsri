<?php
/**
 * CaptSri - Admin Comments Moderation
 */
require_once '../includes/auth.php';
Auth::require2FA();

$pdo = getDB();
$pageTitle = 'Blog Comments';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $id     = (int)($_POST['id'] ?? 0);
        $action = $_POST['action'] ?? '';
        if (in_array($action, ['approved', 'spam', 'pending'])) {
            $pdo->prepare("UPDATE blog_comments SET status = ? WHERE id = ?")->execute([$action, $id]);
            setFlash('success', 'Comment status updated.');
        } elseif ($action === 'delete') {
            $pdo->prepare("DELETE FROM blog_comments WHERE id = ?")->execute([$id]);
            setFlash('success', 'Comment deleted.');
        }
    }
    redirect(SITE_URL . '/admin/comments.php');
}

$comments = $pdo->query("
    SELECT c.*, p.title AS post_title, p.slug AS post_slug
    FROM blog_comments c
    LEFT JOIN blog_posts p ON p.id = c.post_id
    ORDER BY c.created_at DESC LIMIT 50
")->fetchAll();

require_once 'includes/admin-header.php';
?>

<div class="admin-card">
  <div class="admin-card-header">
    <h3>All Comments</h3>
  </div>
  <div style="overflow-x:auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Author</th>
          <th>Comment</th>
          <th>Article</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($comments)): ?>
          <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:var(--gray-400);">No comments yet.</td></tr>
        <?php else: ?>
          <?php foreach ($comments as $c): ?>
            <tr>
              <td>
                <strong><?= clean($c['name']) ?></strong>
                <div style="font-size:.75rem;color:var(--gray-400);"><?= clean($c['email']) ?></div>
              </td>
              <td style="max-width:300px;"><?= clean($c['comment']) ?></td>
              <td><?= clean($c['post_title'] ?? '—') ?></td>
              <td>
                <span class="badge <?= $c['status'] === 'approved' ? 'badge-success' : ($c['status'] === 'pending' ? 'badge-warning' : 'badge-danger') ?>">
                  <?= clean(ucfirst($c['status'])) ?>
                </span>
              </td>
              <td><?= formatDate($c['created_at'], 'M j, Y') ?></td>
              <td>
                <form method="POST" style="display:flex;gap:.4rem;flex-wrap:wrap;">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= $c['id'] ?>">
                  <?php if ($c['status'] !== 'approved'): ?>
                    <button name="action" value="approved" class="btn btn-sm btn-secondary" style="padding:.3rem .6rem;">Approve</button>
                  <?php endif; ?>
                  <button name="action" value="delete" class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border-color:#fca5a5;padding:.3rem .6rem;" onclick="return confirm('Delete comment?')">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
