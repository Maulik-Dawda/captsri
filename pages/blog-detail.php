<?php
/**
 * CaptSri - Blog Post Detail Page
 */
require_once '../config/database.php';
require_once '../includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if (empty($slug)) {
    header('HTTP/1.0 404 Not Found');
    header('Location: ' . SITE_URL . '/pages/blog.php');
    exit;
}

$pdo  = getDB();
$stmt = $pdo->prepare("
    SELECT p.*, c.name AS cat_name, c.slug AS cat_slug, u.full_name AS author_name, u.bio AS author_bio, u.avatar AS author_avatar
    FROM blog_posts p
    LEFT JOIN blog_categories c ON c.id = p.category_id
    LEFT JOIN admin_users u ON u.id = p.author_id
    WHERE p.slug = ? AND p.status = 'published' AND p.published_at <= NOW()
    LIMIT 1
");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    header('HTTP/1.0 404 Not Found');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post Not Found | CaptSri</title>
  <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body>
  <div style="display:flex;align-items:center;justify-content:center;min-height:100vh;text-align:center;padding:2rem;">
    <div>
      <div style="font-size:4rem;margin-bottom:1rem;">⚓</div>
      <h1 style="font-size:2rem;margin-bottom:1rem;">Post Not Found</h1>
      <p style="margin-bottom:2rem;color:#6b7280;">The blog post you are looking for doesn't exist or has been removed.</p>
      <a href="<?= SITE_URL ?>/pages/blog.php" class="btn btn-primary">Back to Blog</a>
    </div>
  </div>
</body>
</html>
<?php
    exit;
}

// Increment view count
incrementViewCount($post['id']);

// Tags
$tags = !empty($post['tags']) ? array_filter(array_map('trim', explode(',', $post['tags']))) : [];

// Related posts
$relStmt = $pdo->prepare("
    SELECT p.title, p.slug, p.published_at, p.featured_image, p.excerpt, c.name AS cat_name
    FROM blog_posts p
    LEFT JOIN blog_categories c ON c.id = p.category_id
    WHERE p.status = 'published' AND p.published_at <= NOW() AND p.id != ?
      AND (p.category_id = ? OR p.id IN (SELECT post_id FROM blog_post_tags bpt JOIN blog_post_tags bpt2 ON bpt.tag_id = bpt2.tag_id WHERE bpt2.post_id = ?))
    ORDER BY p.published_at DESC
    LIMIT 3
");
try {
    $relStmt->execute([$post['id'], $post['category_id'], $post['id']]);
    $relatedPosts = $relStmt->fetchAll();
} catch (Exception $e) {
    // Fallback: just get recent posts from same category
    $relStmt2 = $pdo->prepare("SELECT p.title, p.slug, p.published_at, p.featured_image, p.excerpt, c.name AS cat_name FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id WHERE p.status='published' AND p.published_at<=NOW() AND p.id != ? AND p.category_id = ? ORDER BY p.published_at DESC LIMIT 3");
    $relStmt2->execute([$post['id'], $post['category_id']]);
    $relatedPosts = $relStmt2->fetchAll();
}

// Sidebar
$categories  = getCategories();
$recentStmt  = $pdo->prepare("SELECT title, slug, published_at FROM blog_posts WHERE status='published' AND published_at<=NOW() AND id != ? ORDER BY published_at DESC LIMIT 5");
$recentStmt->execute([$post['id']]);
$recentPosts = $recentStmt->fetchAll();

$pageTitle = $post['meta_title'] ?: $post['title'];
$metaDesc  = $post['meta_description'] ?: $post['excerpt'];
$currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

$extraCss = '<meta property="og:type" content="article">
<meta property="article:published_time" content="' . date('c', strtotime($post['published_at'])) . '">';

require_once '../includes/header.php';
?>

<!-- ====== PAGE HERO (COMPACT) ====== -->
<section class="page-hero page-hero-sm">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= SITE_URL ?>">Home</a>
      <span>›</span>
      <a href="<?= asset('pages/blog.php') ?>">Blog</a>
      <span>›</span>
      <?php if (!empty($post['cat_name'])): ?>
        <a href="<?= asset('pages/blog.php') ?>?cat=<?= urlencode($post['cat_slug']) ?>"><?= clean($post['cat_name']) ?></a>
        <span>›</span>
      <?php endif; ?>
      <span><?= clean($post['title']) ?></span>
    </nav>
  </div>
</section>

<!-- ====== BLOG DETAIL ====== -->
<section class="section">
  <div class="container">
    <div class="blog-detail-layout">

      <!-- ====== ARTICLE ====== -->
      <article class="blog-article">

        <!-- Featured Image -->
        <?php if (!empty($post['featured_image'])): ?>
          <div class="blog-article-featured-image">
            <img src="<?= UPLOAD_URL . clean($post['featured_image']) ?>" alt="<?= clean($post['title']) ?>">
          </div>
        <?php endif; ?>

        <!-- Category Badge -->
        <?php if (!empty($post['cat_name'])): ?>
          <div class="blog-article-category-badge">
            <a href="<?= asset('pages/blog.php') ?>?cat=<?= urlencode($post['cat_slug']) ?>" class="badge badge-primary">
              <?= clean($post['cat_name']) ?>
            </a>
          </div>
        <?php endif; ?>

        <!-- Title -->
        <h1 class="blog-article-title"><?= clean($post['title']) ?></h1>

        <!-- Meta -->
        <div class="blog-article-meta">
          <div class="blog-article-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <time datetime="<?= date('Y-m-d', strtotime($post['published_at'])) ?>">
              <?= formatDate($post['published_at'], 'F j, Y') ?>
            </time>
          </div>
          <?php if (!empty($post['author_name'])): ?>
            <div class="blog-article-meta-item">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              <?= clean($post['author_name']) ?>
            </div>
          <?php endif; ?>
          <div class="blog-article-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <?= readingTime($post['content'] ?? '') ?> min read
          </div>
          <div class="blog-article-meta-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            <?= number_format($post['view_count'] ?? 0) ?> views
          </div>
        </div>

        <!-- Content -->
        <div class="blog-article-content prose">
          <?= $post['content'] ?>
        </div>

        <!-- Tags -->
        <?php if (!empty($tags)): ?>
          <div class="blog-article-tags">
            <span class="tags-label">Tags:</span>
            <?php foreach ($tags as $tag): ?>
              <span class="tag"><?= clean($tag) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Share Buttons -->
        <div class="blog-article-share">
          <span class="share-label">Share this article:</span>
          <div class="share-buttons">
            <a href="https://twitter.com/intent/tweet?text=<?= urlencode($post['title']) ?>&url=<?= urlencode($currentUrl) ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-twitter" aria-label="Share on Twitter">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
              Twitter
            </a>
            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode($currentUrl) ?>&title=<?= urlencode($post['title']) ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-linkedin" aria-label="Share on LinkedIn">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
              LinkedIn
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($currentUrl) ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-facebook" aria-label="Share on Facebook">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
              Facebook
            </a>
            <button class="share-btn share-copy" onclick="navigator.clipboard.writeText('<?= addslashes($currentUrl) ?>').then(()=>{this.textContent='Copied!';setTimeout(()=>{this.innerHTML='<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'18\' height=\'18\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\'><rect x=\'9\' y=\'9\' width=\'13\' height=\'13\' rx=\'2\' ry=\'2\'/><path d=\'M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1\'/></svg> Copy Link\'},2000)})" aria-label="Copy link">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
              Copy Link
            </button>
          </div>
        </div>

        <!-- Author Bio -->
        <?php if (!empty($post['author_name'])): ?>
          <div class="blog-article-author">
            <div class="author-avatar">
              <?php if (!empty($post['author_avatar'])): ?>
                <img src="<?= clean($post['author_avatar']) ?>" alt="<?= clean($post['author_name']) ?>">
              <?php else: ?>
                <div class="author-avatar-placeholder">
                  <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
                </div>
              <?php endif; ?>
            </div>
            <div class="author-info">
              <div class="author-name"><?= clean($post['author_name']) ?></div>
              <p class="author-bio"><?= !empty($post['author_bio']) ? clean($post['author_bio']) : 'Maritime arbitration expert with decades of experience in shipping law and dispute resolution.' ?></p>
            </div>
          </div>
        <?php endif; ?>

        <!-- Related Posts -->
        <?php if (!empty($relatedPosts)): ?>
          <div class="blog-related">
            <h3 class="blog-related-title">Related Articles</h3>
            <div class="blog-grid blog-grid-sm">
              <?php foreach ($relatedPosts as $rp): ?>
                <article class="blog-card">
                  <a href="<?= asset('pages/blog-detail.php') ?>?slug=<?= urlencode($rp['slug']) ?>" class="blog-card-image-link">
                    <div class="blog-card-image">
                      <?php if (!empty($rp['featured_image'])): ?>
                        <img src="<?= UPLOAD_URL . clean($rp['featured_image']) ?>" alt="<?= clean($rp['title']) ?>" loading="lazy">
                      <?php else: ?>
                        <div class="blog-card-image-placeholder"><span>⚓</span></div>
                      <?php endif; ?>
                      <?php if (!empty($rp['cat_name'])): ?>
                        <span class="blog-card-category"><?= clean($rp['cat_name']) ?></span>
                      <?php endif; ?>
                    </div>
                  </a>
                  <div class="blog-card-body">
                    <div class="blog-card-meta">
                      <time><?= formatDate($rp['published_at'], 'M j, Y') ?></time>
                    </div>
                    <h3 class="blog-card-title">
                      <a href="<?= asset('pages/blog-detail.php') ?>?slug=<?= urlencode($rp['slug']) ?>">
                        <?= clean($rp['title']) ?>
                      </a>
                    </h3>
                    <?php if (!empty($rp['excerpt'])): ?>
                      <p class="blog-card-excerpt"><?= clean(substr($rp['excerpt'], 0, 100)) ?>...</p>
                    <?php endif; ?>
                    <a href="<?= asset('pages/blog-detail.php') ?>?slug=<?= urlencode($rp['slug']) ?>" class="blog-card-link">Read More →</a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

      </article>

      <!-- ====== SIDEBAR ====== -->
      <aside class="blog-sidebar">

        <!-- Author Card -->
        <?php if (!empty($post['author_name'])): ?>
          <div class="sidebar-widget sidebar-author">
            <div class="sidebar-author-avatar">
              <?php if (!empty($post['author_avatar'])): ?>
                <img src="<?= clean($post['author_avatar']) ?>" alt="<?= clean($post['author_name']) ?>">
              <?php else: ?>
                <div class="author-avatar-placeholder">
                  <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
                </div>
              <?php endif; ?>
            </div>
            <div class="sidebar-author-name"><?= clean($post['author_name']) ?></div>
            <p class="sidebar-author-bio"><?= !empty($post['author_bio']) ? clean($post['author_bio']) : 'Maritime arbitration expert with 50+ years of experience.' ?></p>
          </div>
        <?php endif; ?>

        <!-- Categories -->
        <div class="sidebar-widget">
          <h4 class="sidebar-widget-title">Categories</h4>
          <ul class="sidebar-categories">
            <li><a href="<?= asset('pages/blog.php') ?>"><span>All Posts</span></a></li>
            <?php foreach ($categories as $category): ?>
              <li>
                <a href="<?= asset('pages/blog.php') ?>?cat=<?= urlencode($category['slug']) ?>"
                   class="<?= ($post['cat_slug'] ?? '') === $category['slug'] ? 'active' : '' ?>">
                  <span><?= clean($category['name']) ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Recent Posts -->
        <div class="sidebar-widget">
          <h4 class="sidebar-widget-title">Recent Posts</h4>
          <ul class="sidebar-recent-posts">
            <?php foreach ($recentPosts as $rp): ?>
              <li>
                <a href="<?= asset('pages/blog-detail.php') ?>?slug=<?= urlencode($rp['slug']) ?>" class="sidebar-recent-post">
                  <div>
                    <span class="sidebar-recent-post-title"><?= clean($rp['title']) ?></span>
                    <time class="sidebar-recent-post-date"><?= formatDate($rp['published_at'], 'M j, Y') ?></time>
                  </div>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Newsletter -->
        <div class="sidebar-widget sidebar-newsletter">
          <div class="newsletter-icon">✉</div>
          <h4 class="sidebar-widget-title">Maritime Insights</h4>
          <p>Get expert maritime law updates delivered to your inbox monthly.</p>
          <form action="<?= asset('pages/newsletter-subscribe.php') ?>" method="POST" class="newsletter-form">
            <?= csrfField() ?>
            <input type="email" name="email" placeholder="Your email address" required>
            <button type="submit" class="btn btn-primary btn-block">Subscribe</button>
          </form>
        </div>

        <!-- CTA Widget -->
        <div class="sidebar-widget sidebar-cta">
          <h4>Need Expert Advice?</h4>
          <p>Schedule a free consultation with Capt. A.K. Srivastava.</p>
          <a href="<?= asset('pages/contact.php') ?>" class="btn btn-secondary btn-block">Book Free Consultation</a>
        </div>

      </aside>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
