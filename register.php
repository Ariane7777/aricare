<?php
session_start();
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
require_once 'database/connection.php';
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($name)||empty($email)||empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $chk = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        $chk_count = $chk ? mysqli_num_rows($chk) : 0;
        if ($chk_count > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            if (mysqli_query($conn, "INSERT INTO users(name,email,password,role) VALUES('$name','$email','$hash','user')")) {
                $success = 'Account created! You can now sign in.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="assets/css/register.css">

<!-- page-specific styles are moved to assets/css/register.css -->



<div class="auth-page">
  <div class="auth-left">
    <div class="auth-left-content">
      <h2>Start for free</h2>
      <p>Create your account and start managing your medications in minutes. No credit card needed.</p>
      <img src="assets/images/login.jpg" alt="AriCare register">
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

      <h1>Create account</h1>
      <p class="sub">Join AriCare and take control of your health.</p>

      <?php if ($error):   ?><div class="flash flash-error"><?= $error ?></div><?php endif; ?>
      <?php if ($success): ?><div class="flash flash-success"><?= $success ?></div><?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label class="form-label">Full name</label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Ariane Kiegoum"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm password</label>
            <input type="password" name="confirm" class="form-control" placeholder="Repeat password" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="font-size:15px;padding:13px;margin-top:4px">
          Create My Account
        </button>
      </form>

      <div class="auth-switch">
        Already have an account? <a href="login.php">Sign in here</a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>


