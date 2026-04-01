<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$pg   = basename($_SERVER['PHP_SELF']);
$uname = $_SESSION['user_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AriCare — <?= ucfirst(str_replace('.php','',$pg)) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- TOP NAV -->
<header class="navbar">
  <div class="navbar-inner">
    <a href="dashboard.php" class="brand">
      <div class="brand-mark">
        <svg viewBox="0 0 20 20" fill="none">
          <rect x="2" y="8" width="16" height="7" rx="3.5" fill="white" opacity="0.9"/>
          <rect x="2" y="8" width="8" height="7" rx="3.5 0 0 3.5" fill="rgba(255,255,255,0.4)"/>
          <rect x="9" y="5" width="2" height="13" rx="1" fill="white" opacity="0.85"/>
        </svg>
      </div>
      <span class="brand-name">Ari<span>Care</span></span>
    </a>
    <nav class="nav-links">
      <span style="font-size:14px;color:var(--muted);font-family:'Outfit',sans-serif">
        Hello, <strong style="color:var(--dark)"><?= htmlspecialchars($uname) ?></strong>
      </span>
      <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
        <a href="admin_dashboard.php" class="<?= $pg==='admin_dashboard.php'?'active':'' ?>" style="margin-left:8px">Admin</a>
      <?php endif; ?>
      <a href="settings.php" class="<?= $pg==='settings.php'?'active':'' ?>" style="margin-left:8px">Settings</a>
      <a href="logout.php" class="btn btn-outline btn-sm" style="margin-left:4px">Logout</a>
    </nav>
  </div>
</header>

<div class="app-wrap">
<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-label">Main</div>

  <a href="dashboard.php" class="sidebar-item <?= $pg==='dashboard.php'?'active':'' ?>">
    <div class="s-icon">
      <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
        <rect x="1" y="1" width="6" height="6" rx="2" fill="currentColor"/>
        <rect x="9" y="1" width="6" height="6" rx="2" fill="currentColor" opacity="0.5"/>
        <rect x="1" y="9" width="6" height="6" rx="2" fill="currentColor" opacity="0.5"/>
        <rect x="9" y="9" width="6" height="6" rx="2" fill="currentColor"/>
      </svg>
    </div>
    Dashboard
  </a>

  <div class="sidebar-spacer"></div>
  <div class="sidebar-bottom">
    <a href="logout.php" class="sidebar-item" style="color:var(--red)">
      <div class="s-icon">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
          <path d="M6 14H3a1 1 0 01-1-1V3a1 1 0 011-1h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          <path d="M10 11l3-3-3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          <line x1="13" y1="8" x2="6" y2="8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
      </div>
      Logout
    </a>
  </div>
</aside>

<main class="main">
