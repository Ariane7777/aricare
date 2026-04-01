<?php
require_once 'database/connection.php';
include 'includes/dashboard_header.php';
$uid = $_SESSION['user_id'];
$success = $error = '';

$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$uid"));

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action = $_POST['action'] ?? '';

    if ($action==='profile') {
        $name  = trim(mysqli_real_escape_string($conn,$_POST['name']));
        $email = trim(mysqli_real_escape_string($conn,$_POST['email']));
        if (!$name||!$email) { $error='Name and email are required.'; }
        elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) { $error='Invalid email address.'; }
        else {
            $chk=mysqli_query($conn,"SELECT id FROM users WHERE email='$email' AND id!=$uid");
            $chk_count = $chk ? mysqli_num_rows($chk) : 0;
            if ($chk_count>0) { $error='Email already used by another account.'; }
            else {
                mysqli_query($conn,"UPDATE users SET name='$name',email='$email' WHERE id=$uid");
                $_SESSION['user_name']=$name;
                $success='Profile updated successfully.';
                $user['name']=$name; $user['email']=$email;
            }
        }
    }

    if ($action==='password') {
        $cur = $_POST['current_password'];
        $new = $_POST['new_password'];
        $con = $_POST['confirm_password'];
        if (!$cur||!$new||!$con) { $error='All password fields are required.'; }
        elseif (!password_verify($cur,$user['password'])) { $error='Current password is incorrect.'; }
        elseif (strlen($new)<6) { $error='New password must be at least 6 characters.'; }
        elseif ($new!==$con) { $error='New passwords do not match.'; }
        else {
            $hash=password_hash($new,PASSWORD_DEFAULT);
            mysqli_query($conn,"UPDATE users SET password='$hash' WHERE id=$uid");
            $success='Password changed successfully.';
        }
    }

    if ($action==='delete') {
        if (($_POST['confirm_text']??'') === 'DELETE') {
            mysqli_query($conn,"DELETE FROM users WHERE id=$uid");
            session_destroy(); header("Location: index.php"); exit();
        } else { $error='Type DELETE exactly to confirm.'; }
    }
}

$meds  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM medicines WHERE user_id=$uid"))['c'];
$doses = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM history WHERE user_id=$uid"))['c'];
?>

<div class="flex-between mb-32">
  <div>
    <h1 class="page-title">Settings</h1>
    <p class="page-sub">Manage your profile and account preferences.</p>
  </div>
</div>

<?php if($success): ?><div class="flash flash-success"><?= $success ?></div><?php endif; ?>
<?php if($error):   ?><div class="flash flash-error"><?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px" class="fade-up">

  <!-- LEFT: PROFILE -->
  <div style="display:flex;flex-direction:column;gap:20px">

    <!-- Profile summary card -->
    <div class="card">
      <div style="display:flex;align-items:center;gap:18px;padding-bottom:20px;margin-bottom:20px;border-bottom:1px solid var(--border-light)">
        <div style="width:64px;height:64px;border-radius:50%;
                    background:linear-gradient(135deg,var(--green),var(--green-mid));
                    display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
            <circle cx="14" cy="11" r="6" fill="white" opacity="0.9"/>
            <ellipse cx="14" cy="24" rx="10" ry="5.5" fill="white" opacity="0.65"/>
          </svg>
        </div>
        <div>
          <div style="font-family:'Outfit',sans-serif;font-size:18px;font-weight:800"><?= htmlspecialchars($user['name']) ?></div>
          <div style="font-size:13px;color:var(--muted)"><?= htmlspecialchars($user['email']) ?></div>
          <div style="font-size:12px;color:var(--faint);margin-top:2px">Member since <?= date('d F Y',strtotime($user['created_at'])) ?></div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div style="background:var(--green-pale);border-radius:var(--r-sm);padding:14px;text-align:center">
          <div style="font-family:'Outfit',sans-serif;font-size:24px;font-weight:800;color:var(--green)"><?= $meds ?></div>
          <div style="font-size:12px;font-weight:600;color:var(--muted)">Medicines</div>
        </div>
        <div style="background:var(--blue-light);border-radius:var(--r-sm);padding:14px;text-align:center">
          <div style="font-family:'Outfit',sans-serif;font-size:24px;font-weight:800;color:var(--blue)"><?= $doses ?></div>
          <div style="font-size:12px;font-weight:600;color:var(--muted)">Doses Logged</div>
        </div>
      </div>
    </div>

    <!-- Edit profile -->
    <div class="card">
      <div class="card-header"><h3 class="card-title">Edit Profile</h3></div>
      <form method="POST">
        <input type="hidden" name="action" value="profile">
        <div class="form-group">
          <label class="form-label">Full name</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
      </form>
    </div>

  </div>

  <!-- RIGHT: PASSWORD + DANGER -->
  <div style="display:flex;flex-direction:column;gap:20px">

    <!-- Change password -->
    <div class="card">
      <div class="card-header"><h3 class="card-title">Change Password</h3></div>
      <form method="POST">
        <input type="hidden" name="action" value="password">
        <div class="form-group">
          <label class="form-label">Current password</label>
          <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
        </div>
        <div class="form-group">
          <label class="form-label">New password</label>
          <input type="password" name="new_password" class="form-control" placeholder="At least 6 characters" required>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm new password</label>
          <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password" required>
        </div>
        <button type="submit" class="btn btn-outline btn-block">Update Password</button>
      </form>
    </div>

    <!-- Danger zone -->
    <div class="card" style="border-color:#FECACA">
      <div class="card-header">
        <h3 class="card-title" style="color:var(--red)">Danger Zone</h3>
      </div>
      <p style="font-size:14px;margin-bottom:18px;color:var(--muted)">
        Deleting your account permanently removes all your medicines, schedules, alerts and history. This action cannot be undone.
      </p>
      <button class="btn btn-danger btn-sm" onclick="openModal('deleteModal')">Delete My Account</button>
    </div>

  </div>
</div>

<!-- DELETE MODAL -->
<div class="overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-top">
      <h3 style="color:var(--red)">Delete Account</h3>
      <button class="modal-close-btn" onclick="closeModal('deleteModal')">&#x2715;</button>
    </div>
    <p style="font-size:14px;color:var(--muted);margin-bottom:22px">
      This will permanently delete your account and all your data. To confirm, type <strong style="color:var(--dark)">DELETE</strong> in the field below.
    </p>
    <form method="POST">
      <input type="hidden" name="action" value="delete">
      <div class="form-group">
        <label class="form-label">Type DELETE to confirm</label>
        <input type="text" name="confirm_text" class="form-control" placeholder="DELETE" required>
      </div>
      <div class="flex gap-12">
        <button type="submit" class="btn btn-danger" style="flex:1">Yes, Delete Everything</button>
        <button type="button" class="btn btn-outline" onclick="closeModal('deleteModal')" style="flex:1">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
</script>

<?php include 'includes/dashboard_footer.php'; ?>
