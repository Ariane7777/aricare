<?php
require_once 'database/connection.php';
include 'includes/dashboard_header.php';
$uid     = $_SESSION['user_id'];
$success = '';

// MARK TAKEN
if (isset($_GET['take'])) {
    $sid    = (int)$_GET['take'];
    $med_id = (int)$_GET['med_id'];
    $sched  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT sch_time FROM schedules WHERE id=$sid"));
    if ($sched) {
        $dt = date('Y-m-d').' '.$sched['sch_time'];
        $ex = mysqli_query($conn,"SELECT id FROM history WHERE user_id=$uid AND schedule_id=$sid AND DATE(schedules_time)=CURDATE()");
        $ex_count = $ex ? mysqli_num_rows($ex) : 0;
        if ($ex_count===0)
            mysqli_query($conn,"INSERT INTO history(user_id,medicine_id,schedule_id,schedules_time,taken_at,status) VALUES($uid,$med_id,$sid,'$dt',NOW(),'taken')");
        else
            mysqli_query($conn,"UPDATE history SET status='taken',taken_at=NOW() WHERE user_id=$uid AND schedule_id=$sid AND DATE(schedules_time)=CURDATE()");
        $success='Dose marked as taken.';
    }
}
// DISMISS
if (isset($_GET['dismiss'])) {
    $aid=(int)$_GET['dismiss'];
    mysqli_query($conn,"UPDATE alerts SET status='dismissed' WHERE id=$aid AND user_id=$uid");
    $success='Alert dismissed.';
}

$now   = date('H:i:s');
$alerts= mysqli_query($conn,
    "SELECT a.*,s.sch_time,m.name as mname,m.dosage,m.color,m.instructions
     FROM alerts a
     JOIN schedules s ON a.schedule_id=s.id
     JOIN medicines m ON a.medicine_id=m.id
     WHERE a.user_id=$uid AND a.status='active'
     ORDER BY s.sch_time ASC");
if (!$alerts) {
    error_log('Alerts query failed: '.mysqli_error($conn));
    $alerts = mysqli_query($conn,"SELECT NULL AS id,NULL AS user_id,NULL AS medicine_id,NULL AS schedule_id,NULL AS alerts_time,NULL AS status,NULL AS sch_time,NULL AS mname,NULL AS dosage,NULL AS color,NULL AS instructions WHERE 0");
}

$taken_today = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM history WHERE user_id=$uid AND status='taken' AND DATE(taken_at)=CURDATE()"))['c'];
$total_alerts = mysqli_num_rows($alerts);
?>

<div class="flex-between mb-32">
  <div>
    <h1 class="page-title">Alerts</h1>
    <p class="page-sub">Your active medication reminders for <?= date('l, d F Y') ?>.</p>
  </div>
</div>

<?php if($success): ?><div class="flash flash-success"><?= $success ?></div><?php endif; ?>

<!-- SUMMARY -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px" class="fade-up">
  <div class="stat-box">
    <div class="stat-box-top">
      <div>
        <div class="stat-value" style="color:var(--orange)"><?= $total_alerts ?></div>
        <div class="stat-name">Active Alerts</div>
      </div>
      <div class="stat-box-icon" style="background:var(--orange-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <path d="M10 2C10 2 5.5 4.5 5.5 10v2.5H3.5v1.5h13V12.5h-2V10c0-5.5-4.5-8-4.5-8z" fill="#F07A3A" opacity="0.85"/>
          <rect x="8" y="15.5" width="4" height="2.5" rx="1.25" fill="#F07A3A" opacity="0.6"/>
        </svg>
      </div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-box-top">
      <div>
        <div class="stat-value text-green"><?= $taken_today ?></div>
        <div class="stat-name">Taken Today</div>
      </div>
      <div class="stat-box-icon" style="background:var(--green-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <circle cx="10" cy="10" r="8" stroke="#2D9E6A" stroke-width="1.8" fill="none"/>
          <path d="M6.5 10.5L9 13L13.5 7.5" stroke="#2D9E6A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-box-top">
      <div>
        <div class="stat-value" style="color:var(--blue)"><?= date('h:i A') ?></div>
        <div class="stat-name">Current Time</div>
      </div>
      <div class="stat-box-icon" style="background:var(--blue-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <circle cx="10" cy="10" r="8" stroke="#3A85C8" stroke-width="1.8" fill="none"/>
          <path d="M10 6v4l2.5 2.5" stroke="#3A85C8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
    </div>
  </div>
</div>

<?php
mysqli_data_seek($alerts, 0);
if ($total_alerts === 0): ?>
  <div class="card fade-up-2" style="text-align:center;padding:60px 24px">
    <img src="assets/images/empty.jpg" style="width:110px;margin:0 auto 18px" alt="">
    <h3 style="margin-bottom:8px">No active alerts</h3>
    <p style="color:var(--muted);margin-bottom:20px">All clear! Add medicines and schedules to start getting reminders.</p>
    <a href="medicines.php" class="btn btn-primary btn-sm">Add Medicines</a>
  </div>
<?php else: ?>

<div style="display:flex;flex-direction:column;gap:12px" class="fade-up-2">
  <?php while($a=mysqli_fetch_assoc($alerts)):
    $at      = strtotime($a['sch_time']);
    $diff    = round(($at - strtotime($now)) / 60);

    if ($diff < -30) {
      $label='Overdue'; $bc='var(--red)'; $bg='var(--red-light)'; $badge='badge-red';
    } elseif ($diff <= 0) {
      $label='Due Now'; $bc='var(--red)'; $bg='var(--red-light)'; $badge='badge-red';
    } elseif ($diff <= 30) {
      $label="In {$diff} min"; $bc='var(--orange)'; $bg='var(--orange-light)'; $badge='badge-orange';
    } else {
      $label='Upcoming'; $bc='var(--blue)'; $bg='var(--blue-light)'; $badge='badge-blue';
    }
  ?>
  <div class="alert-item fade-up" style="border-left-color:<?= $bc ?>">
    <div class="alert-item-icon" style="background:<?= $bg ?>">
      <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
        <path d="M11 2.5C11 2.5 6 5.3 6 11.5v2.8H3.8v1.7h14.4v-1.7H16v-2.8c0-6.2-5-9-5-9z" fill="<?= $bc ?>" opacity="0.85"/>
        <rect x="8.8" y="17" width="4.4" height="2.8" rx="1.4" fill="<?= $bc ?>" opacity="0.6"/>
      </svg>
    </div>
    <div class="alert-item-body">
      <div class="alert-item-name">
        <span class="med-dot" style="background:<?= htmlspecialchars($a['color']) ?>;margin-right:6px"></span>
        <?= htmlspecialchars($a['mname']) ?>
        <span style="font-size:13px;color:var(--muted);font-weight:400;margin-left:6px"><?= htmlspecialchars($a['dosage']) ?></span>
      </div>
      <div class="alert-item-meta">
        <?= date('h:i A', $at) ?>
        <?php if($a['instructions']): ?> &nbsp;·&nbsp; <?= htmlspecialchars($a['instructions']) ?><?php endif; ?>
      </div>
    </div>
    <span class="badge <?= $badge ?>" style="margin-right:8px"><?= $label ?></span>
    <div class="flex gap-8">
      <a href="alerts.php?take=<?= $a['schedule_id'] ?>&med_id=<?= $a['medicine_id'] ?>"
         class="btn btn-primary btn-sm">Mark Taken</a>
      <a href="alerts.php?dismiss=<?= $a['id'] ?>" class="btn btn-outline btn-sm"
         onclick="return confirm('Dismiss this alert?')">Dismiss</a>
    </div>
  </div>
  <?php endwhile; ?>
</div>

<?php endif; ?>

<?php include 'includes/dashboard_footer.php'; ?>
