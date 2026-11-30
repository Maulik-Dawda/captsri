<?php
/**
 * CaptSri - Admin Header Include
 */
$adminCurrentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | CaptSri Admin' : 'CaptSri Admin' ?></title>
  <link rel="icon" href="<?= SITE_URL ?>/images/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css?v=2.1">
  <?php if (isset($extraCss)) echo $extraCss; ?>
  <style>
    body { background: #f0f2f7; }
  </style>
</head>
<body class="admin-body">
<div class="admin-layout">

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
  <div class="admin-sidebar-logo">
    <div class="icon">CS</div>
    <div>
      <strong>Capt Sri</strong>
      <span>Admin Panel</span>
    </div>
  </div>

  <nav class="admin-nav">
    <div class="admin-nav-section">
      <a href="<?= SITE_URL ?>/admin/dashboard.php" class="<?= $adminCurrentPage === 'dashboard' ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Dashboard
      </a>
    </div>

    <div class="admin-nav-section">
      <div class="admin-nav-section-label">Blog</div>
      <a href="<?= SITE_URL ?>/admin/posts.php" class="<?= $adminCurrentPage === 'posts' ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        All Posts
      </a>
      <a href="<?= SITE_URL ?>/admin/post-edit.php" class="<?= $adminCurrentPage === 'post-edit' ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        New Post
      </a>
      <a href="<?= SITE_URL ?>/admin/categories.php" class="<?= $adminCurrentPage === 'categories' ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        Categories
      </a>
      <a href="<?= SITE_URL ?>/admin/comments.php" class="<?= $adminCurrentPage === 'comments' ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Comments
      </a>
    </div>

    <div class="admin-nav-section">
      <div class="admin-nav-section-label">Manage</div>
      <a href="<?= SITE_URL ?>/admin/inquiries.php" class="<?= $adminCurrentPage === 'inquiries' ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        Inquiries
      </a>
    </div>

    <div class="admin-nav-section">
      <div class="admin-nav-section-label">Settings</div>
      <a href="<?= SITE_URL ?>/admin/profile.php" class="<?= $adminCurrentPage === 'profile' ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Profile
      </a>
      <a href="<?= SITE_URL ?>/admin/2fa-setup.php" class="<?= $adminCurrentPage === '2fa-setup' ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        2FA Setup
      </a>
      <a href="<?= SITE_URL ?>" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        View Site
      </a>
      <a href="<?= SITE_URL ?>/admin/logout.php" style="color: #ef4444 !important;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </a>
    </div>
  </nav>
</aside>

<!-- Main Content -->
<main class="admin-main">
  <!-- Admin Header -->
  <header class="admin-header">
    <div style="display:flex;align-items:center;gap:1rem;">
      <button id="adminSidebarToggle" style="background:none;border:none;cursor:pointer;padding:0.25rem;display:none;" aria-label="Toggle sidebar">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <span class="admin-header-title"><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard' ?></span>
    </div>
    <div style="display:flex;align-items:center;gap:1rem;">
      <span style="font-size:0.85rem;color:#6b7280;"><?= htmlspecialchars(Auth::user()['full_name'] ?? '') ?></span>
      <div style="width:36px;height:36px;border-radius:50%;background:#301A4B;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.85rem;">
        <?= strtoupper(substr(Auth::user()['full_name'] ?? 'A', 0, 1)) ?>
      </div>
    </div>
  </header>

  <!-- Page Content -->
  <div class="admin-content">
    <?php displayFlash(); ?>
