<?php
/**
 * CaptSri - Navigation Header Include
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$isHome = ($currentPage === 'index');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= isset($metaDesc) ? clean($metaDesc) : 'Capt. A.K. Srivastava — Maritime Arbitration, Mediation & Shipping Advisory services across UAE, London, Singapore and India.' ?>">
  <meta name="keywords" content="maritime arbitration, shipping disputes, marine claims, LMAA, DIAC, charter party, cargo claims, demurrage, marine insurance, Capt Sri">
  <meta property="og:title" content="<?= isset($pageTitle) ? clean($pageTitle) . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE ?>">
  <meta property="og:description" content="<?= isset($metaDesc) ? clean($metaDesc) : 'Expert maritime arbitration, mediation and shipping advisory.' ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= SITE_URL ?>">
  <title><?= isset($pageTitle) ? clean($pageTitle) . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE ?></title>

  <!-- Favicon -->
  <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Stylesheet -->
  <link rel="stylesheet" href="<?= asset('css/style.css?v=2.3') ?>">
  <?php if (isset($extraCss)) echo $extraCss; ?>
</head>
<body class="<?= $isHome ? 'home-page' : '' ?>">

<!-- ====== NAVBAR ====== -->
<nav class="navbar <?= $isHome ? 'transparent' : 'scrolled' ?>" id="navbar">
  <div class="container">
    <div class="nav-inner">
      <!-- Logo -->
      <a href="<?= SITE_URL ?>" class="nav-logo">
        <div class="nav-logo-icon">CS</div>
        <div class="nav-logo-text">
          <strong>Capt Sri</strong>
          <span>Your Arbitration Edge</span>
        </div>
      </a>

      <!-- Desktop Links -->
      <nav class="nav-links">
        <a href="<?= SITE_URL ?>" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Home</a>
        <div class="nav-dropdown">
          <a href="<?= asset('pages/services.php') ?>" class="<?= $currentPage === 'services' ? 'active' : '' ?>">Services</a>
          <div class="dropdown-menu">
            <a href="<?= asset('pages/service-arbitration.php') ?>">
              <span class="icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2 6h4l-2-6z"/><path d="M19 7l-2 6h4l-2-6z"/><path d="M8 21h8"/></svg></span>
              <span>Maritime Arbitration</span>
            </a>
            <a href="<?= asset('pages/service-mediation.php') ?>">
              <span class="icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
              <span>Mediation &amp; ADR</span>
            </a>
            <a href="<?= asset('pages/service-claims.php') ?>">
              <span class="icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
              <span>Marine Claims Advisory</span>
            </a>
            <a href="<?= asset('pages/service-consultation.php') ?>">
              <span class="icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
              <span>Free Consultation</span>
            </a>
          </div>
        </div>
        <a href="<?= asset('pages/about.php') ?>" class="<?= $currentPage === 'about' ? 'active' : '' ?>">About</a>
        <a href="<?= asset('pages/blog.php') ?>" class="<?= $currentPage === 'blog' ? 'active' : '' ?>">Blog</a>
        <a href="<?= asset('pages/contact.php') ?>" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Contact</a>
      </nav>

      <div class="nav-cta">
        <a href="<?= asset('pages/contact.php') ?>" class="btn btn-primary btn-sm">Book Consultation</a>
      </div>

      <!-- Hamburger -->
      <button class="hamburger" id="hamburger" aria-label="Menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu" role="navigation" aria-label="Mobile navigation">
  <button class="mobile-menu-close" id="mobileMenuClose" aria-label="Close menu">✕</button>
  <a href="<?= SITE_URL ?>">Home</a>
  <a href="<?= asset('pages/services.php') ?>">Services</a>
  <a href="<?= asset('pages/service-arbitration.php') ?>" style="padding-left:1.5rem;font-size:.95rem;">↳ Arbitration</a>
  <a href="<?= asset('pages/service-mediation.php') ?>" style="padding-left:1.5rem;font-size:.95rem;">↳ Mediation</a>
  <a href="<?= asset('pages/service-claims.php') ?>" style="padding-left:1.5rem;font-size:.95rem;">↳ Marine Claims</a>
  <a href="<?= asset('pages/about.php') ?>">About</a>
  <a href="<?= asset('pages/blog.php') ?>">Blog</a>
  <a href="<?= asset('pages/contact.php') ?>">Contact</a>
  <a href="<?= asset('pages/contact.php') ?>" class="btn btn-secondary" style="margin-top:1.5rem;">Book Consultation</a>
</div>
