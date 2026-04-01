<?php /* includes/header.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AriCare — Medicine Reminder System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php $pg = basename($_SERVER['PHP_SELF']); ?>
<header class="navbar">
  <div class="navbar-inner">
    <a href="index.php" class="brand">
      <div class="brand-mark">
        <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="2" y="8" width="16" height="7" rx="3.5" fill="white" opacity="0.9"/>
          <rect x="2" y="8" width="8" height="7" rx="0" fill="rgba(255,255,255,0.4)"/>
          <rect x="2" y="8" width="8" height="7" rx="3.5 0 0 3.5" fill="rgba(255,255,255,0.4)"/>
          <rect x="9" y="5" width="2" height="13" rx="1" fill="white" opacity="0.85"/>
        </svg>
      </div>
      <span class="brand-name">Ari<span>Care</span></span>
    </a>
    <nav class="nav-links">
      <a href="index.php"  class="<?= $pg==='index.php'  ? 'active':'' ?>">Home</a>
      <a href="about.php"  class="<?= $pg==='about.php'  ? 'active':'' ?>">About</a>
      <a href="login.php"  class="<?= $pg==='login.php'  ? 'active':'' ?>">Login</a>
      <a href="register.php" class="btn btn-primary btn-sm <?= $pg==='register.php'?'active':'' ?>">Get Started</a>
    </nav>
  </div>
</header>
