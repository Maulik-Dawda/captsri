<?php
/**
 * CaptSri - Admin Create / Edit Blog Post
 */
require_once '../includes/auth.php';
Auth::require2FA();

$pdo  = getDB();
$user = Auth::user();
$id   = (int)($_GET['id'] ?? 0);
$post = null;
$existingTags = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    if (!$post) {
        setFlash('error', 'Article not found.');
        redirect(SITE_URL . '/admin/posts.php');
    }
    $tagStmt = $pdo->prepare("SELECT t.name FROM blog_tags t INNER JOIN blog_post_tags pt ON pt.tag_id = t.id WHERE pt.post_id = ?");
    $tagStmt->execute([$id]);
    $existingTags = implode(', ', $tagStmt->fetchAll(PDO::FETCH_COLUMN));
}

$pageTitle = $post ? 'Edit Article' : 'Write New Article';
$categories = getCategories();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $title      = trim($_POST['title'] ?? '');
        $slugInput  = trim($_POST['slug'] ?? '');
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $excerpt    = trim($_POST['excerpt'] ?? '');
        $content    = $_POST['content'] ?? '';
        $status     = in_array($_POST['status'] ?? '', ['draft', 'published', 'archived']) ? $_POST['status'] : 'draft';
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $metaTitle  = trim($_POST['meta_title'] ?? '');
        $metaDesc   = trim($_POST['meta_description'] ?? '');
        $pubAt      = !empty($_POST['published_at']) ? date('Y-m-d H:i:s', strtotime($_POST['published_at'])) : ($status === 'published' ? date('Y-m-d H:i:s') : null);
        $tagsInput  = trim($_POST['tags'] ?? '');

        if (!$title || !$content) {
            $error = 'Title and content are required.';
        } else {
            $baseSlug = slugify($slugInput ?: $title);
            $slug     = uniqueSlug('blog_posts', $baseSlug ?: 'post', $id ?: null);
            $readTime = readingTime($content);

            $featuredImage = $post['featured_image'] ?? null;
            if (!empty($_FILES['featured_image']['name'])) {
                $uploaded = uploadBlogImage($_FILES['featured_image']);
                if ($uploaded) {
                    $featuredImage = $uploaded;
                } else {
                    $error = 'Image upload failed (max 5MB, JPG/PNG/WebP/GIF only).';
                }
            }

            if (!$error) {
                if ($id) {
                    $pdo->prepare("
                        UPDATE blog_posts SET
                          category_id = ?, title = ?, slug = ?, excerpt = ?, content = ?,
                          featured_image = ?, meta_title = ?, meta_description = ?,
                          status = ?, is_featured = ?, read_time = ?, published_at = ?
                        WHERE id = ?
                    ")->execute([
                        $categoryId, $title, $slug, $excerpt, $content,
                        $featuredImage, $metaTitle, $metaDesc,
                        $status, $isFeatured, $readTime, $pubAt, $id
                    ]);
                    auditLog('update_post', 'blog_posts', $id);
                    $postId = $id;
                    setFlash('success', 'Article updated successfully.');
                } else {
                    $pdo->prepare("
                        INSERT INTO blog_posts
                          (author_id, category_id, title, slug, excerpt, content, featured_image, meta_title, meta_description, status, is_featured, read_time, published_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ")->execute([
                        $user['id'], $categoryId, $title, $slug, $excerpt, $content,
                        $featuredImage, $metaTitle, $metaDesc, $status, $isFeatured, $readTime, $pubAt
                    ]);
                    $postId = (int)$pdo->lastInsertId();
                    auditLog('create_post', 'blog_posts', $postId);
                    setFlash('success', 'Article created successfully.');
                }

                // Sync tags
                $pdo->prepare("DELETE FROM blog_post_tags WHERE post_id = ?")->execute([$postId]);
                if ($tagsInput !== '') {
                    foreach (array_unique(array_filter(array_map('trim', explode(',', $tagsInput)))) as $tagName) {
                        $tagSlug = slugify($tagName);
                        if (!$tagSlug) continue;
                        $tStmt = $pdo->prepare("SELECT id FROM blog_tags WHERE slug = ?");
                        $tStmt->execute([$tagSlug]);
                        $tagId = $tStmt->fetchColumn();
                        if (!$tagId) {
                            $pdo->prepare("INSERT INTO blog_tags (name, slug) VALUES (?, ?)")->execute([$tagName, $tagSlug]);
                            $tagId = $pdo->lastInsertId();
                        }
                        $pdo->prepare("INSERT IGNORE INTO blog_post_tags (post_id, tag_id) VALUES (?, ?)")->execute([$postId, $tagId]);
                    }
                }

                redirect(SITE_URL . '/admin/posts.php');
            }
        }
    }
}

$extraCss = '<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">';
require_once 'includes/admin-header.php';
?>

<?php if ($error): ?>
  <div class="alert alert-error">✗ <?= clean($error) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" id="postForm">
  <?= csrfField() ?>
  <div style="display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start;">
    <!-- Main Editor Column -->
    <div class="admin-card">
      <div class="admin-card-body">
        <div class="form-group">
          <label class="form-label">Article Title *</label>
          <input type="text" name="title" id="postTitle" class="form-control" required value="<?= clean($post['title'] ?? '') ?>" placeholder="Enter compelling maritime article title">
        </div>

        <div class="form-group">
          <label class="form-label">URL Slug</label>
          <input type="text" name="slug" id="postSlug" class="form-control" value="<?= clean($post['slug'] ?? '') ?>" placeholder="auto-generated-from-title">
        </div>

        <div class="form-group">
          <label class="form-label">Excerpt / Summary</label>
          <textarea name="excerpt" class="form-control" rows="3" placeholder="Brief summary shown on blog cards..."><?= clean($post['excerpt'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Article Content *</label>
          <div id="editor"><?= $post['content'] ?? '' ?></div>
          <textarea name="content" id="contentInput" style="display:none;"><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- Sidebar Options -->
    <div style="display:grid;gap:1.5rem;">
      <div class="admin-card">
        <div class="admin-card-header"><h3>Publish Settings</h3></div>
        <div class="admin-card-body">
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <option value="draft" <?= ($post['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
              <option value="published" <?= ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
              <option value="archived" <?= ($post['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control">
              <option value="">Uncategorized</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($post['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                  <?= clean($cat['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Publish Date</label>
            <input type="datetime-local" name="published_at" class="form-control"
                   value="<?= !empty($post['published_at']) ? date('Y-m-d\TH:i', strtotime($post['published_at'])) : date('Y-m-d\TH:i') ?>">
          </div>

          <div class="form-group">
            <label style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;cursor:pointer;">
              <input type="checkbox" name="is_featured" value="1" <?= !empty($post['is_featured']) ? 'checked' : '' ?>>
              Feature this article
            </label>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
            <?= $post ? 'Update Article' : 'Save Article' ?>
          </button>
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-header"><h3>Media &amp; Tags</h3></div>
        <div class="admin-card-body">
          <div class="form-group">
            <label class="form-label">Featured Image</label>
            <?php if (!empty($post['featured_image'])): ?>
              <img src="<?= UPLOAD_URL . clean($post['featured_image']) ?>" alt="" style="border-radius:8px;margin-bottom:.75rem;max-height:140px;object-fit:cover;width:100%;">
            <?php endif; ?>
            <input type="file" name="featured_image" class="form-control" accept="image/*">
          </div>

          <div class="form-group">
            <label class="form-label">Tags (comma-separated)</label>
            <input type="text" name="tags" class="form-control" value="<?= clean($existingTags) ?>" placeholder="LMAA, Arbitration, Demurrage">
          </div>
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-header"><h3>SEO Meta</h3></div>
        <div class="admin-card-body">
          <div class="form-group">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="<?= clean($post['meta_title'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="2"><?= clean($post['meta_description'] ?? '') ?></textarea>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
const quill = new Quill('#editor', {
  theme: 'snow',
  modules: {
    toolbar: [
      [{ header: [2, 3, 4, false] }],
      ['bold', 'italic', 'underline', 'blockquote'],
      [{ list: 'ordered' }, { list: 'bullet' }],
      ['link', 'clean']
    ]
  }
});

document.getElementById('postForm').addEventListener('submit', function() {
  document.getElementById('contentInput').value = quill.root.innerHTML;
});

const titleEl = document.getElementById('postTitle');
const slugEl  = document.getElementById('postSlug');
if (titleEl && slugEl && !slugEl.value) {
  titleEl.addEventListener('input', function() {
    slugEl.value = this.value.toLowerCase().trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/[\s-]+/g, '-')
      .replace(/^-+|-+$/g, '');
  });
}
</script>

<?php require_once 'includes/admin-footer.php'; ?>
