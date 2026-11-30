<?php
/**
 * CaptSri - Admin Contact Inquiries
 */
require_once '../includes/auth.php';
Auth::require2FA();

$pdo = getDB();
$pageTitle = 'Contact Inquiries';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['new', 'read', 'replied', 'closed'])) {
            $pdo->prepare("UPDATE contact_inquiries SET status = ? WHERE id = ?")->execute([$status, $id]);
            setFlash('success', 'Inquiry status updated.');
        } elseif (($_POST['action'] ?? '') === 'delete') {
            $pdo->prepare("DELETE FROM contact_inquiries WHERE id = ?")->execute([$id]);
            setFlash('success', 'Inquiry deleted.');
        }
    }
    redirect(SITE_URL . '/admin/inquiries.php');
}

$inquiries = $pdo->query("SELECT * FROM contact_inquiries ORDER BY created_at DESC LIMIT 100")->fetchAll();

require_once 'includes/admin-header.php';
?>

<div class="admin-card">
  <div class="admin-card-header">
    <h3>All Inquiries</h3>
    <span style="font-size:.8rem;color:var(--gray-400);"><?= count($inquiries) ?> total</span>
  </div>
  <div style="overflow-x:auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Sender</th>
          <th>Service</th>
          <th>Subject &amp; Message</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($inquiries)): ?>
          <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:var(--gray-400);">No inquiries received yet.</td></tr>
        <?php else: ?>
          <?php foreach ($inquiries as $inq): ?>
            <tr>
              <td>
                <strong><?= clean($inq['name']) ?></strong>
                <div style="font-size:.75rem;color:var(--gray-400);"><?= clean($inq['email']) ?></div>
                <?php if ($inq['phone']): ?><div style="font-size:.75rem;color:var(--gray-400);"><?= clean($inq['phone']) ?></div><?php endif; ?>
                <?php if ($inq['company']): ?><div style="font-size:.75rem;color:var(--primary-dark);"><?= clean($inq['company']) ?></div><?php endif; ?>
              </td>
              <td><span class="badge badge-secondary"><?= clean($inq['service_type'] ?: 'General') ?></span></td>
              <td style="max-width:340px;">
                <strong><?= clean($inq['subject']) ?></strong>
                <div style="font-size:.82rem;color:var(--gray-600);margin-top:.25rem;"><?= nl2br(clean($inq['message'])) ?></div>
              </td>
              <td>
                <form method="POST" style="display:inline;">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                  <select name="status" onchange="this.form.submit()" class="form-control" style="padding:.35rem .5rem;font-size:.8rem;width:110px;">
                    <?php foreach (['new', 'read', 'replied', 'closed'] as $st): ?>
                      <option value="<?= $st ?>" <?= $inq['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
              <td><?= formatDate($inq['created_at'], 'M j, Y') ?></td>
              <td>
                <form method="POST" onsubmit="return confirm('Delete this inquiry?');">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                  <input type="hidden" name="action" value="delete">
                  <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border-color:#fca5a5;padding:.35rem .7rem;">Delete</button>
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
