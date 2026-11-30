<?php
/**
 * CaptSri - Blog Listing Page
 */
$pageTitle  = 'Blog & Insights';
$metaDesc   = 'Expert insights on maritime arbitration, shipping disputes, marine claims and international maritime law from Capt. A.K. Srivastava.';

require_once '../includes/header.php';

$pdo    = getDB();
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;
$offset  = ($page - 1) * $perPage;
$cat     = $_GET['cat'] ?? '';

// Build query
$where  = "p.status = 'published' AND p.published_at <= NOW()";
$params = [];
if ($cat) {
    $where   .= " AND c.slug = ?";
    $params[] = $cat;
}

$total = $pdo->prepare("SELECT COUNT(*) FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id WHERE $where");
$total->execute($params);
$totalPosts = $total->fetchColumn();

$stmt = $pdo->prepare("SELECT p.*, c.name AS cat_name, c.slug AS cat_slug, u.full_name AS author FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id LEFT JOIN admin_users u ON u.id = p.author_id WHERE $where ORDER BY p.published_at DESC LIMIT ? OFFSET ?");
$stmt->execute(array_merge($params, [$perPage, $offset]));
$posts = $stmt->fetchAll();

$categories  = getCategories();
$totalPages  = $totalPosts > 0 ? ceil($totalPosts / $perPage) : 1;

// Recent posts for sidebar
$recentStmt = $pdo->prepare("SELECT p.title, p.slug, p.published_at, p.featured_image FROM blog_posts p WHERE p.status = 'published' AND p.published_at <= NOW() ORDER BY p.published_at DESC LIMIT 5");
$recentStmt->execute();
$recentPosts = $recentStmt->fetchAll();
?>

<!-- ====== PAGE HERO ====== -->
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= SITE_URL ?>">Home</a>
      <span>›</span>
      <span>Blog &amp; Insights</span>
    </nav>
    <h1>Blog &amp; Insights</h1>
    <p class="lead">Expert perspectives on maritime arbitration, shipping law, and dispute resolution from 50+ years of industry experience.</p>
  </div>
</section>

<!-- ====== BLOG SECTION ====== -->
<section class="section">
  <div class="container">
    <div class="blog-layout">

      <!-- ====== MAIN: BLOG GRID ====== -->
      <main class="blog-main">
        <?php if ($cat): ?>
          <div class="blog-filter-banner">
            <p>Filtering by category: <strong><?= clean($cat) ?></strong></p>
            <a href="<?= asset('pages/blog.php') ?>" class="btn btn-outline btn-sm">Clear Filter</a>
          </div>
        <?php endif; ?>

        <?php if (empty($posts)): ?>
          <div class="empty-state">
            <div class="empty-state-icon">📝</div>
            <h3>No posts found</h3>
            <p>No blog posts available yet. Check back soon for expert maritime insights.</p>
            <a href="<?= asset('pages/blog.php') ?>" class="btn btn-primary">View All Posts</a>
          </div>
        <?php else: ?>
          <div class="blog-grid">
            <?php foreach ($posts as $post): ?>
              <article class="blog-card">
                <a href="<?= asset('pages/blog-detail.php') ?>?slug=<?= urlencode($post['slug']) ?>" class="blog-card-image-link">
                  <div class="blog-card-image">
                    <?php if (!empty($post['featured_image'])): ?>
                      <img src="<?= UPLOAD_URL . clean($post['featured_image']) ?>" alt="<?= clean($post['title']) ?>" loading="lazy">
                    <?php else: ?>
                      <div class="blog-card-image-placeholder">
                        <span>⚓</span>
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($post['cat_name'])): ?>
                      <span class="blog-card-category"><?= clean($post['cat_name']) ?></span>
                    <?php endif; ?>
                  </div>
                </a>
                <div class="blog-card-body">
                  <div class="blog-card-meta">
                    <time datetime="<?= date('Y-m-d', strtotime($post['published_at'])) ?>">
                      <?= formatDate($post['published_at']) ?>
                    </time>
                    <?php if (!empty($post['author'])): ?>
                      <span>·</span>
                      <span><?= clean($post['author']) ?></span>
                    <?php endif; ?>
                    <span>·</span>
                    <span><?= readingTime($post['content'] ?? '') ?> min read</span>
                  </div>
                  <h3 class="blog-card-title">
                    <a href="<?= asset('pages/blog-detail.php') ?>?slug=<?= urlencode($post['slug']) ?>">
                      <?= clean($post['title']) ?>
                    </a>
                  </h3>
                  <?php if (!empty($post['excerpt'])): ?>
                    <p class="blog-card-excerpt"><?= clean($post['excerpt']) ?></p>
                  <?php endif; ?>
                  <a href="<?= asset('pages/blog-detail.php') ?>?slug=<?= urlencode($post['slug']) ?>" class="blog-card-link">
                    Read More →
                  </a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <!-- Pagination -->
          <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Blog pagination">
              <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?><?= $cat ? '&cat=' . urlencode($cat) : '' ?>" class="pagination-btn" aria-label="Previous page">‹ Prev</a>
              <?php endif; ?>

              <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                <a href="?page=<?= $p ?><?= $cat ? '&cat=' . urlencode($cat) : '' ?>"
                   class="pagination-btn <?= $p === $page ? 'active' : '' ?>"
                   aria-current="<?= $p === $page ? 'page' : 'false' ?>">
                  <?= $p ?>
                </a>
              <?php endfor; ?>

              <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?><?= $cat ? '&cat=' . urlencode($cat) : '' ?>" class="pagination-btn" aria-label="Next page">Next ›</a>
              <?php endif; ?>
            </nav>
          <?php endif; ?>

        <?php endif; ?>
      </main>

      <!-- ====== SIDEBAR ====== -->
      <aside class="blog-sidebar">

        <!-- Categories -->
        <div class="sidebar-widget">
          <h4 class="sidebar-widget-title">Categories</h4>
          <ul class="sidebar-categories">
            <li>
              <a href="<?= asset('pages/blog.php') ?>" class="<?= !$cat ? 'active' : '' ?>">
                <span>All Posts</span>
                <span class="count"><?= $totalPosts ?></span>
              </a>
            </li>
            <?php foreach ($categories as $category): ?>
              <li>
                <a href="<?= asset('pages/blog.php') ?>?cat=<?= urlencode($category['slug']) ?>"
                   class="<?= $cat === $category['slug'] ? 'active' : '' ?>">
                  <span><?= clean($category['name']) ?></span>
                  <?php
                    $catCount = $pdo->prepare("SELECT COUNT(*) FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id WHERE p.status = 'published' AND p.published_at <= NOW() AND c.slug = ?");
                    $catCount->execute([$category['slug']]);
                    $cnt = $catCount->fetchColumn();
                  ?>
                  <span class="count"><?= $cnt ?></span>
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
                  <?php if (!empty($rp['featured_image'])): ?>
                    <img src="<?= UPLOAD_URL . clean($rp['featured_image']) ?>" alt="<?= clean($rp['title']) ?>" loading="lazy">
                  <?php else: ?>
                    <div class="sidebar-recent-post-thumb-placeholder">⚓</div>
                  <?php endif; ?>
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
          <h4>Need Legal Advice?</h4>
          <p>Schedule a free consultation with Capt. A.K. Srivastava — 50+ years of maritime expertise.</p>
          <a href="<?= asset('pages/contact.php') ?>" class="btn btn-secondary btn-block">Book Free Consultation</a>
        </div>

      </aside>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
