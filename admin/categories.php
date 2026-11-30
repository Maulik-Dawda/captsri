<?php
/**
 * CaptSri - Admin Categories Management
 */
require_once '../includes/auth.php';
require_once '../includes/functions.php';
startSecureSession();
Auth::require2FA();

$pdo = getDB();
$pageTitle = 'Blog Categories';

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid CSRF token.');
        redirect(SITE_URL . '/admin/categories.php');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $name  = trim($_POST['name'] ?? '');
        $desc  = trim($_POST['description'] ?? '');
        $color = $_POST['color'] ?? '#6DB1BF';
        $sort  = (int)($_POST['sort_order'] ?? 0);
        $id    = (int)($_POST['id'] ?? 0);

        if (!$name) { setFlash('error', 'Name is required.'); redirect(SITE_URL . '/admin/categories.php'); }

        $slug = uniqueSlug('blog_categories', slugify($name), $id ?: null);

        if ($id) {
            $pdo->prepare("UPDATE blog_categories SET name=?,slug=?,description=?,color=?,sort_order=? WHERE id=?")
                ->execute([$name, $slug, $desc, $color, $sort, $id]);
            setFlash('success', 'Category updated.');
        } else {
            $pdo->prepare("INSERT INTO blog_categories (name,slug,description,color,sort_order) VALUES(?,?,?,?,?)")
                ->execute([$name, $slug, $desc, $color, $sort]);
            setFlash('success', 'Category created.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM blog_categories WHERE id=?")->execute([$id]);
        setFlash('success', 'Category deleted.');
    }
    redirect(SITE_URL . '/admin/categories.php');
}

$categories = $pdo->query("SELECT bc.*, COUNT(bp.id) as post_count FROM blog_categories bc LEFT JOIN blog_posts bp ON bp.category_id = bc.id GROUP BY bc.id ORDER BY bc.sort_order, bc.name")->fetchAll();

// Edit mode
$editing = null;
if (isset($_GET['edit'])) {
    $editStmt = $pdo->prepare("SELECT * FROM blog_categories WHERE id=?");
    $editStmt->execute([(int)$_GET['edit']]);
    $editing = $editStmt->fetch();
}

require_once 'includes/admin-header.php';
?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:2rem;align-items:start;">

  <!-- Categories List -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h3>All Categories</h3>
      <span style="font-size:.8rem;color:#9ba3af;"><?= count($categories) ?> categories</span>
    </div>
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Slug</th>
            <th>Posts</th>
            <th>Color</th>
            <th>Order</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $cat): ?>
          <tr>
            <td style="font-weight:600;"><?= clean($cat['name']) ?></td>
            <td><code style="font-size:.75rem;color:#6b7280;"><?= clean($cat['slug']) ?></code></td>
            <td><?= $cat['post_count'] ?></td>
            <td><span style="display:inline-block;width:20px;height:20px;background:<?= clean($cat['color']) ?>;border-radius:4px;"></span></td>
            <td><?= (int)$cat['sort_order'] ?></td>
            <td>
              <div style="display:flex;gap:.5rem;">
                <a href="?edit=<?= $cat['id'] ?>" class="btn btn-sm btn-outline" style="padding:.4rem .75rem;">Edit</a>
                <form method="post" onsubmit="return confirm('Delete this category?');" style="display:inline;">
                  <?= csrfField() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                  <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border-color:#fca5a5;padding:.4rem .75rem;">Delete</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add/Edit Form -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h3><?= $editing ? 'Edit Category' : 'Add Category' ?></h3>
    </div>
    <div class="admin-card-body">
      <form method="post">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>

        <div class="form-group">
          <label class="form-label">Name <span style="color:#ef4444;">*</span></label>
          <input type="text" name="name" class="form-control" value="<?= clean($editing['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"><?= clean($editing['description'] ?? '') ?></textarea>
        </div>
        <div class="form-row" style="grid-template-columns:1fr 1fr;">
          <div class="form-group">
            <label class="form-label">Color</label>
            <input type="color" name="color" class="form-control" value="<?= clean($editing['color'] ?? '#6DB1BF') ?>" style="height:42px;padding:.3rem;">
          </div>
          <div class="form-group">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="<?= (int)($editing['sort_order'] ?? 0) ?>">
          </div>
        </div>

        <div style="display:flex;gap:.75rem;">
          <button type="submit" class="btn btn-primary btn-sm"><?= $editing ? 'Update' : 'Add Category' ?></button>
          <?php if ($editing): ?>
            <a href="<?= SITE_URL ?>/admin/categories.php" class="btn btn-sm btn-outline">Cancel</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

</div>

<?php require_once 'includes/admin-footer.php'; ?>
