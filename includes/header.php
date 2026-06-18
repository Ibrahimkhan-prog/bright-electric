<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentPath = $_SERVER['REQUEST_URI'];

// Helper: build root-relative path prefix so assets/links work from /pages/ too
$root = (strpos($currentPath, '/pages/') === 0) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title><?= htmlspecialchars($pageTitle ?? 'Bright-Electric') ?> – Bright-Electric Home Services</title>
<meta name="description" content="<?= htmlspecialchars($pageDesc ?? 'Bright-Electric Home Services – Residential Electrical and HVAC experts in Greater Montreal.') ?>">
<link rel="icon" type="image/svg+xml" href="/assets/images/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<!-- Skeleton loader -->
<div class="skeleton-overlay" id="skeletonOverlay">

  <!-- header skeleton -->
  <div class="sk-header">
    <div class="sk sk-logo"></div>
    <div class="sk-nav">
      <span class="sk"></span>
      <span class="sk"></span>
      <span class="sk"></span>
      <span class="sk"></span>
    </div>
    <div class="sk sk-btn"></div>
  </div>

  <!-- hero skeleton -->
  <div class="sk-hero">
    <div class="sk-hero-text">
      <div class="sk sk-line-lg"></div>
      <div class="sk sk-line-md"></div>
      <div class="sk sk-line-sm"></div>
      <div class="sk sk-line-sm2"></div>
      <div class="sk sk-line-sm3"></div>
      <div class="sk sk-cta"></div>
    </div>
    <div class="sk sk-hero-img"></div>
  </div>

  <!-- trust bar skeleton -->
  <div class="sk-trust">
    <?php for($i=0;$i<5;$i++): ?>
    <div class="sk-trust-item">
      <div class="sk-icon"></div>
      <div class="sk sk-t1"></div>
      <div class="sk sk-t2"></div>
      <div class="sk sk-t3"></div>
    </div>
    <?php endfor; ?>
  </div>

  <!-- content section skeleton -->
  <div class="sk-section">
    <div class="sk sk-section-title"></div>
    <div class="sk-cards">
      <div class="sk sk-card"></div>
      <div class="sk sk-card"></div>
      <div class="sk sk-card"></div>
    </div>
  </div>

</div>

<!-- NO top bar, NO emergency strip — per brief -->

<!-- ═══════════════════════════════════ HEADER ═══════════════════════════════════ -->
<header class="site-header" id="site-header">
  <div class="header-wrap">

    <!-- Logo only — no emergency notice -->
    <div class="header-left">
      <a href="/index.php" class="site-logo" aria-label="Bright-Electric Home">
        <img src="/assets/images/logo.svg"
             alt="Bright-Electric Home Services"
             width="220" height="52">
      </a>
    </div>

    <!-- Desktop Nav: Home · Services · About · Contact -->
    <nav class="site-nav" id="siteNav" aria-label="Primary">
      <ul class="nav-root">

        <!-- Home -->
        <li class="nav-item">
          <a href="/index.php"
             class="nav-link <?= ($currentPage === 'index') ? 'is-active' : '' ?>">
            Home
          </a>
        </li>

      <!-- Services -->
        <li class="nav-item">
          <a href="/pages/services.php"
             class="nav-link <?= ($currentPage === 'services') ? 'is-active' : '' ?>">
            Services
          </a>
        </li>

        <!-- About -->
        <li class="nav-item">
          <a href="/pages/about.php"
             class="nav-link <?= ($currentPage === 'about') ? 'is-active' : '' ?>">
            About
          </a>
        </li>

        <!-- Contact -->
        <li class="nav-item">
          <a href="/pages/contact.php"
             class="nav-link <?= ($currentPage === 'contact') ? 'is-active' : '' ?>">
            Contact
          </a>
        </li>

      </ul>
    </nav>

    <!-- Right: Book CTA + hamburger -->
    <div class="header-right">
      <a href="/pages/contact.php" class="btn btn-primary header-cta">BOOK APPOINTMENT</a>
      <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>

  </div><!-- /.header-wrap -->
</header>

<!-- Mobile drawer backdrop -->
<div class="nav-backdrop" id="navBackdrop"></div>
