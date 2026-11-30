<?php
/**
 * CaptSri - Admin Dashboard
 */
require_once '../includes/auth.php';
Auth::require2FA();

$pdo = getDB();
$pageTitle = 'Dashboard';

$totalPosts     = (int)$pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
$publishedPosts = (int)$pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn();
$pendingComments = (int)$pdo->query("SELECT COUNT(*) FROM blog_comments WHERE status = 'pending'")->fetchColumn();
$newInquiries   = (int)$pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE status = 'new'")->fetchColumn();

$recentPosts = $pdo->query("
    SELECT p.id, p.title, p.status, p.view_count, p.created_at, c.name AS category_name
    FROM blog_posts p
    LEFT JOIN blog_categories c ON c.id = p.category_id
    ORDER BY p.created_at DESC LIMIT 5
")->fetchAll();

$recentInquiries = $pdo->query("
    SELECT id, name, email, service_type, subject, status, created_at
    FROM contact_inquiries
    ORDER BY created_at DESC LIMIT 5
")->fetchAll();

require_once 'includes/admin-header.php';
?>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.25rem;margin-bottom:2rem;">
  <div class="stat-card">
    <div class="stat-card-icon primary">📝</div>
    <div>
      <div class="num"><?= $totalPosts ?></div>
      <div class="label">Total Articles</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon success">✓</div>
    <div>
      <div class="num"><?= $publishedPosts ?></div>
      <div class="label">Published</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon warning">💬</div>
    <div>
      <div class="num"><?= $pendingComments ?></div>
      <div class="label">Pending Comments</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon secondary">✉</div>
    <div>
      <div class="num"><?= $newInquiries ?></div>
      <div class="label">New Inquiries</div>
    </div>
  </div>
</div>

<div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem;">
  <a href="<?= SITE_URL ?>/admin/post-edit.php" class="btn btn-primary btn-sm">+ Write New Article</a>
  <a href="<?= SITE_URL ?>/admin/inquiries.php" class="btn btn-secondary btn-sm">View Inquiries</a>
  <a href="<?= SITE_URL ?>/admin/2fa-setup.php" class="btn btn-outline btn-sm">Security &amp; 2FA</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
  <!-- Recent Posts -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h3>Recent Blog Posts</h3>
      <a href="<?= SITE_URL ?>/admin/posts.php" style="font-size:.82rem;">View All &rarr;</a>
    </div>
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Title</th>
            <th>Status</th>
            <th>Views</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentPosts)): ?>
            <tr><td colspan="3" style="text-align:center;color:var(--gray-400);">No articles yet.</td></tr>
          <?php else: ?>
            <?php foreach ($recentPosts as $p): ?>
              <tr>
                <td>
                  <a href="<?= SITE_URL ?>/admin/post-edit.php?id=<?= $p['id'] ?>" style="font-weight:600;color:var(--secondary);">
                    <?= clean($p['title']) ?>
                  </a>
                  <div style="font-size:.75rem;color:var(--gray-400);"><?= clean($p['category_name'] ?? 'Uncategorized') ?></div>
                </td>
                <td>
                  <span class="badge <?= $p['status'] === 'published' ? 'badge-success' : 'badge-warning' ?>">
                    <?= clean(ucfirst($p['status'])) ?>
                  </span>
                </td>
                <td><?= (int)$p['view_count'] ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Recent Inquiries -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h3>Recent Inquiries</h3>
      <a href="<?= SITE_URL ?>/admin/inquiries.php" style="font-size:.82rem;">View All &rarr;</a>
    </div>
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Sender</th>
            <th>Subject</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentInquiries)): ?>
            <tr><td colspan="3" style="text-align:center;color:var(--gray-400);">No inquiries yet.</td></tr>
          <?php else: ?>
            <?php foreach ($recentInquiries as $inq): ?>
              <tr>
                <td>
                  <strong><?= clean($inq['name']) ?></strong>
                  <div style="font-size:.75rem;color:var(--gray-400);"><?= clean($inq['email']) ?></div>
                </td>
                <td><?= clean($inq['subject']) ?></td>
                <td>
                  <span class="badge <?= $inq['status'] === 'new' ? 'badge-primary' : 'badge-secondary' ?>">
                    <?= clean(ucfirst($inq['status'])) ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
