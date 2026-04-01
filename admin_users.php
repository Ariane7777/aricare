<?php
require_once 'database/connection.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
if (($_SESSION['user_role'] ?? 'user') !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

$msg = '';
if (isset($_GET['action'], $_GET['user_id'])) {
    $uid = intval($_GET['user_id']);
    if ($uid === $_SESSION['user_id']) {
        $msg = 'You cannot modify your own admin role from this screen.';
    } else {
        if ($_GET['action'] === 'promote') {
            mysqli_query($conn, "UPDATE users SET role='admin' WHERE id=$uid");
            $msg = 'User promoted to admin.';
        } elseif ($_GET['action'] === 'demote') {
            mysqli_query($conn, "UPDATE users SET role='user' WHERE id=$uid");
            $msg = 'User demoted to user.';
        } elseif ($_GET['action'] === 'delete') {
            mysqli_query($conn, "DELETE FROM users WHERE id=$uid");
            $msg = 'User deleted.';
        }
    }
    header('Location: admin_users.php');
    exit();
}

include 'includes/dashboard_header.php';
$users = mysqli_query($conn, "SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC");
?>

<div class="container">
  <div class="flex-between mb-32">
    <div>
      <h1 class="page-title">User Management</h1>
      <p class="page-sub">Admin tools for managing users and roles.</p>
    </div>
    <a href="admin_dashboard.php" class="btn btn-ghost">Back to Admin Dashboard</a>
  </div>

  <?php if (!empty($msg)): ?>
    <div class="flash flash-success"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <div class="table-card">
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
      <tbody>
        <?php while ($u = mysqli_fetch_assoc($users)): ?>
        <tr>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['role']) ?></td>
          <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
          <td>
            <?php if ($u['id'] != $_SESSION['user_id']): ?>
              <?php if ($u['role'] === 'user'): ?>
                <a href="admin_users.php?action=promote&user_id=<?= $u['id'] ?>" class="btn btn-sm btn-ghost">Promote</a>
              <?php else: ?>
                <a href="admin_users.php?action=demote&user_id=<?= $u['id'] ?>" class="btn btn-sm btn-ghost">Demote</a>
              <?php endif; ?>
              <a href="admin_users.php?action=delete&user_id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete user?');">Delete</a>
            <?php else: ?>
              <span style="color:#aaa;font-size:12px;">Current</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/dashboard_footer.php'; ?>