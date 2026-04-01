<?php
session_start();
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
require_once 'database/connection.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = $_POST['password'];
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $res  = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
        $user = mysqli_fetch_assoc($res);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'] ?? 'user';

            if ($_SESSION['user_role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $error = 'Incorrect email or password. Please try again.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="assets/css/login.css">

<!-- page-specific styles are moved to assets/css/login.css -->



<div class="auth-page">
  <div class="auth-left">
    <div class="auth-left-content">
      <h2>Welcome back</h2>
      <p>Sign in to manage your medications and stay on track with your health goals.</p>
      <img src="assets/images/7.jpeg" alt="AriCare login">
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-form-wrap">
      <div class="auth-brand">
        <div class="auth-brand-mark">
          <svg viewBox="0 0 22 22" fill="none">
            <rect x="2" y="9" width="18" height="8" rx="4" fill="white" opacity="0.9"/>
            <rect x="2" y="9" width="9" height="8" rx="4 0 0 4" fill="rgba(255,255,255,0.4)"/>
            <rect x="10" y="5.5" width="2.5" height="15" rx="1.25" fill="white" opacity="0.85"/>
          </svg>
        </div>
        <span class="auth-brand-name">Ari<span>Care</span></span>
      </div>

      <h1>Sign in</h1>
      <p class="sub">Enter your credentials to access your account.</p>

      <?php if ($error): ?>
      <div class="flash flash-error"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control"
                 placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Your password" required>
        </div>
        <div class="form-forgot"><a href="#">Forgot your password?</a></div>
        <button type="submit" class="btn btn-primary btn-block" style="font-size:15px;padding:13px">
          Sign In
        </button>
      </form>

      <div class="auth-divider">or</div>
      <div class="auth-switch">
        Don't have an account? <a href="register.php">Create one free</a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>


