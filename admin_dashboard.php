<?php
require_once 'database/connection.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
if (($_SESSION['user_role'] ?? 'user') !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

// Handle user management actions
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_user'])) {
        $name = trim(mysqli_real_escape_string($conn, $_POST['new_name']));
        $email = trim(mysqli_real_escape_string($conn, $_POST['new_email']));
        $password = $_POST['new_password'];
        $role = $_POST['new_role'];

        if (empty($name) || empty($email) || empty($password)) {
            $msg = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $msg = 'Password must be at least 6 characters.';
        } else {
            $chk = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
            if (mysqli_num_rows($chk) > 0) {
                $msg = 'An account with this email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if (mysqli_query($conn, "INSERT INTO users(name,email,password,role) VALUES('$name','$email','$hash','$role')")) {
                    $msg = 'User added successfully!';
                } else {
                    $msg = 'Error adding user.';
                }
            }
        }
    } elseif (isset($_POST['edit_user'])) {
        $user_id = intval($_POST['edit_user_id']);
        $name = trim(mysqli_real_escape_string($conn, $_POST['edit_name']));
        $email = trim(mysqli_real_escape_string($conn, $_POST['edit_email']));
        $role = $_POST['edit_role'];
        $password = $_POST['edit_password'];

        if (empty($name) || empty($email)) {
            $msg = 'Name and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = 'Please enter a valid email address.';
        } else {
            $chk = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' AND id != $user_id");
            if (mysqli_num_rows($chk) > 0) {
                $msg = 'This email is already taken by another user.';
            } else {
                $update_sql = "UPDATE users SET name='$name', email='$email', role='$role'";
                if (!empty($password)) {
                    if (strlen($password) < 6) {
                        $msg = 'Password must be at least 6 characters.';
                    } else {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $update_sql .= ", password='$hash'";
                    }
                }
                $update_sql .= " WHERE id=$user_id";

                if (empty($msg) && mysqli_query($conn, $update_sql)) {
                    $msg = 'User updated successfully!';
                } elseif (empty($msg)) {
                    $msg = 'Error updating user.';
                }
            }
        }
    } elseif (isset($_POST['delete_user_id'])) {
        $user_id = intval($_POST['delete_user_id']);
        if ($user_id === $_SESSION['user_id']) {
            $msg = 'You cannot delete your own account.';
        } else {
            mysqli_query($conn, "DELETE FROM history WHERE user_id=$user_id");
            mysqli_query($conn, "DELETE FROM schedules WHERE user_id=$user_id");
            mysqli_query($conn, "DELETE FROM medicines WHERE user_id=$user_id");
            mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");
            $msg = 'User and all associated data deleted successfully!';
        }
    }
}

include 'includes/dashboard_header.php';

$users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM users"))['c'];
$meds_count  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM medicines"))['c'];
$scheds_count= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM schedules"))['c'];
$history_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM history"))['c'];

// Get users with their medicines
$users_with_meds = mysqli_query($conn, "
    SELECT 
        u.id, u.name, u.email, u.role,
        GROUP_CONCAT(DISTINCT m.name ORDER BY m.name SEPARATOR ', ') as medicines,
        COUNT(DISTINCT m.id) as medicine_count
    FROM users u 
    LEFT JOIN medicines m ON u.id = m.user_id 
    WHERE u.id != " . $_SESSION['user_id'] . " OR u.id = " . $_SESSION['user_id'] . "
    GROUP BY u.id, u.name, u.email, u.role
    ORDER BY u.name
");

// Get today's dose status for all users
$dose_status = mysqli_query($conn, "
    SELECT 
        u.name as user_name, u.email as user_email,
        m.name as medicine_name, m.dosage,
        s.sch_time, s.days_of_weeks,
        COALESCE(h.status, 'pending') as status
    FROM schedules s
    JOIN users u ON s.user_id = u.id
    JOIN medicines m ON s.medicine_id = m.id
    LEFT JOIN history h ON s.id = h.schedule_id AND DATE(h.schedules_time) = CURDATE()
    ORDER BY u.name, s.sch_time
");

$recent_history = mysqli_query($conn, "SELECT h.*, m.name AS medicine_name, u.name AS user_name FROM history h JOIN medicines m ON h.medicine_id=m.id JOIN users u ON h.user_id=u.id ORDER BY h.schedules_time DESC LIMIT 6");
?>

<div class="container">

<style>
.btn-xs { padding: 4px 8px; font-size: 12px; border-radius: 4px; }
.modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; display: none; }
.modal-box { position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%); background: white; border-radius: 12px; padding: 24px; max-width: 500px; width: 90%; }
</style>

<?php if (!empty($msg)): ?>
<div class="flash flash-success" style="margin-bottom:24px">
  <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<script>
function showAddUserForm() { document.getElementById('addUserForm').style.display = 'block'; }
function hideAddUserForm() { document.getElementById('addUserForm').style.display = 'none'; }
function editUser(id, name, email, role) {
  document.getElementById('edit_user_id').value = id;
  document.getElementById('edit_name').value = name;
  document.getElementById('edit_email').value = email;
  document.getElementById('edit_role').value = role;
  document.getElementById('editUserModal').style.display = 'block';
}
function hideEditModal() { document.getElementById('editUserModal').style.display = 'none'; }
document.addEventListener('click', function(e) {
  if (e.target.classList.contains('modal-overlay')) hideEditModal();
});
</script>
  <div class="flex-between mb-32">
    <div>
      <h1 class="page-title">Admin Dashboard</h1>
      <p class="page-sub">Hello, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>. Manage users and system-wide data here.</p>
    </div>
  </div>

  <div class="stats-row fade-up">
    <div class="stat-box">
      <div class="stat-box-top">
        <div>
          <div class="stat-value text-green"><?= $users_count ?></div>
          <div class="stat-name">Total Users</div>
        </div>
      </div>
    </div>
    <div class="stat-box">
      <div class="stat-box-top">
        <div>
          <div class="stat-value text-green"><?= $meds_count ?></div>
          <div class="stat-name">Total Medicines</div>
        </div>
      </div>
    </div>
    <div class="stat-box">
      <div class="stat-box-top">
        <div>
          <div class="stat-value text-red"><?= $scheds_count ?></div>
          <div class="stat-name">Total Schedules</div>
        </div>
      </div>
    </div>
    <div class="stat-box">
      <div class="stat-box-top">
        <div>
          <div class="stat-value" style="color:var(--purple)"><?= $history_count ?></div>
          <div class="stat-name">Total History</div>
        </div>
      </div>
    </div>
  </div>

  <div class="fade-up-2">
    <div class="flex-between mb-16">
      <h3 style="font-size:16px;font-family:'Outfit',sans-serif">User Management</h3>
      <button type="button" class="btn btn-primary btn-sm" onclick="showAddUserForm()">+ Add User</button>
    </div>

    <!-- Add User Form -->
    <div id="addUserForm" class="table-card" style="display:none;margin-bottom:24px;">
      <h4 style="margin-bottom:16px;font-family:'Outfit',sans-serif">Add New User</h4>
      <form method="POST" action="">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="new_name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="new_email" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="new_password" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Role</label>
            <select name="new_role" class="form-control" required>
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div style="display:flex;gap:8px">
          <button type="submit" name="add_user" class="btn btn-primary btn-sm">Add User</button>
          <button type="button" class="btn btn-ghost btn-sm" onclick="hideAddUserForm()">Cancel</button>
        </div>
      </form>
    </div>

    <!-- Users Table -->
    <div class="table-card">
      <table>
        <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Medicines</th><th>Actions</th></tr></thead>
        <tbody>
          <?php while ($u = mysqli_fetch_assoc($users_with_meds)): ?>
            <tr>
              <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
              <td style="font-size:13px;color:var(--muted)"><?= htmlspecialchars($u['email']) ?></td>
              <td><span class="badge <?= $u['role'] === 'admin' ? 'badge-red' : 'badge-blue' ?>"><?= htmlspecialchars($u['role']) ?></span></td>
              <td>
                <?php if ($u['medicines']): ?>
                  <div style="display:flex;flex-wrap:wrap;gap:4px">
                    <?php foreach (explode(', ', $u['medicines']) as $med): ?>
                      <span class="badge badge-green" style="font-size:11px"><?= htmlspecialchars($med) ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php else: ?>
                  <span style="color:var(--muted);font-size:12px">No medicines</span>
                <?php endif; ?>
              </td>
              <td>
                <div style="display:flex;gap:4px">
                  <button class="btn btn-ghost btn-xs" onclick="editUser(<?= $u['id'] ?>, '<?= addslashes($u['name']) ?>', '<?= addslashes($u['email']) ?>', '<?= $u['role'] ?>')">Edit</button>
                  <?php if ($u['id'] != $_SESSION['user_id']): ?>
                    <form method="POST" action="" style="display:inline" onsubmit="return confirm('Delete this user and all their data?')">
                      <input type="hidden" name="delete_user_id" value="<?= $u['id'] ?>">
                      <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal-overlay">
      <div class="modal-box">
        <h4 style="margin-bottom:16px;font-family:'Outfit',sans-serif">Edit User</h4>
        <form method="POST" action="">
          <input type="hidden" name="edit_user_id" id="edit_user_id">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
            <div class="form-group">
              <label class="form-label">Full Name</label>
              <input type="text" name="edit_name" id="edit_name" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email</label>
              <input type="email" name="edit_email" id="edit_email" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label">Password (optional)</label>
              <input type="password" name="edit_password" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">Role</label>
              <select name="edit_role" id="edit_role" class="form-control" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </div>
          </div>
          <div style="display:flex;gap:8px">
            <button type="submit" name="edit_user" class="btn btn-primary btn-sm">Update User</button>
            <button type="button" class="btn btn-ghost btn-sm" onclick="hideEditModal()">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="fade-up-2">
    <div class="flex-between mb-16">
      <h3 style="font-size:16px;font-family:'Outfit',sans-serif">Today's Dose Status</h3>
    </div>
    <div class="table-card">
      <table>
        <thead><tr><th>User</th><th>Medicine</th><th>Dosage</th><th>Time</th><th>Status</th></tr></thead>
        <tbody>
          <?php while ($d = mysqli_fetch_assoc($dose_status)): ?>
            <tr>
              <td>
                <div>
                  <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($d['user_name']) ?></div>
                  <div style="font-size:11px;color:var(--muted)"><?= htmlspecialchars($d['user_email']) ?></div>
                </div>
              </td>
              <td><strong><?= htmlspecialchars($d['medicine_name']) ?></strong></td>
              <td><span class="badge badge-green"><?= htmlspecialchars($d['dosage']) ?></span></td>
              <td style="font-weight:700;color:var(--green)"><?= date('h:i A', strtotime($d['sch_time'])) ?></td>
              <td>
                <?php if($d['status'] === 'taken'): ?>
                  <span class="badge badge-green">✓ Taken</span>
                <?php elseif($d['status'] === 'missed'): ?>
                  <span class="badge badge-red">✗ Missed</span>
                <?php else: ?>
                  <span class="badge badge-yellow">○ Pending</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include 'includes/dashboard_footer.php'; ?>