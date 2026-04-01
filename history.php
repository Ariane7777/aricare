<?php
require_once 'database/connection.php';
include 'includes/dashboard_header.php';
$uid = $_SESSION['user_id'];

$filter = $_GET['filter'] ?? 'all';
$where  = "h.user_id=$uid";
if ($filter==='taken')  $where.=" AND h.status='taken'";
if ($filter==='missed') $where.=" AND h.status='missed'";

$history = mysqli_query($conn,
    "SELECT h.*,m.name,m.dosage,m.color FROM history h
     JOIN medicines m ON h.medicine_id=m.id WHERE $where
     ORDER BY h.schedules_time DESC");
if (!$history) {
    error_log('History query failed: '.mysqli_error($conn));
    $history = mysqli_query($conn,"SELECT NULL AS id,NULL AS user_id,NULL AS medicine_id,NULL AS schedules_time,NULL AS taken_at,NULL AS status,NULL AS name,NULL AS dosage,NULL AS color WHERE 0");
}
$history_count = mysqli_num_rows($history);

$total  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM history WHERE user_id=$uid"))['c'];
$taken  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM history WHERE user_id=$uid AND status='taken'"))['c'];
$missed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM history WHERE user_id=$uid AND status='missed'"))['c'];
$rate   = $total>0 ? round($taken/$total*100) : 0;
?>

<div class="flex-between mb-32">
  <div>
    <h1 class="page-title">History</h1>
    <p class="page-sub">Your complete medication intake record.</p>
  </div>
</div>

<!-- STATS -->
<div class="stats-row fade-up">
  <div class="stat-box">
    <div class="stat-box-top">
      <div><div class="stat-value" style="color:var(--blue)"><?= $total ?></div><div class="stat-name">Total Doses</div></div>
      <div class="stat-box-icon" style="background:var(--blue-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <rect x="3" y="2" width="14" height="16" rx="3" stroke="#3A85C8" stroke-width="1.8" fill="none"/>
          <rect x="6" y="6"  width="8" height="1.5" rx="0.75" fill="#3A85C8" opacity="0.5"/>
          <rect x="6" y="9"  width="8" height="1.5" rx="0.75" fill="#3A85C8" opacity="0.5"/>
          <rect x="6" y="12" width="5" height="1.5" rx="0.75" fill="#3A85C8" opacity="0.5"/>
        </svg>
      </div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-box-top">
      <div><div class="stat-value text-green"><?= $taken ?></div><div class="stat-name">Taken</div></div>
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
      <div><div class="stat-value text-red"><?= $missed ?></div><div class="stat-name">Missed</div></div>
      <div class="stat-box-icon" style="background:var(--red-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <circle cx="10" cy="10" r="8" stroke="#D94F4F" stroke-width="1.8" fill="none"/>
          <path d="M7 13L13 7M7 7L13 13" stroke="#D94F4F" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </div>
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-box-top">
      <div><div class="stat-value" style="color:var(--purple)"><?= $rate ?>%</div><div class="stat-name">Adherence Rate</div></div>
      <div class="stat-box-icon" style="background:var(--purple-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <rect x="2" y="14" width="3" height="4.5" rx="1.2" fill="#6B4FAF"/>
          <rect x="7" y="10" width="3" height="8.5" rx="1.2" fill="#6B4FAF" opacity="0.7"/>
          <rect x="12" y="6"  width="3" height="12.5" rx="1.2" fill="#6B4FAF" opacity="0.5"/>
          <path d="M3 11 L5.5 7 L9.5 9.5 L16 3" stroke="#6B4FAF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
    </div>
  </div>
</div>

<!-- PROGRESS -->
<?php if($total>0): ?>
<div class="card mb-24 fade-up-2" style="margin-bottom:22px">
  <div class="flex-between mb-8">
    <span style="font-family:'Outfit',sans-serif;font-size:14px;font-weight:700">Overall Adherence Rate</span>
    <span style="font-family:'Outfit',sans-serif;font-size:14px;font-weight:800;color:var(--green)"><?= $rate ?>%</span>
  </div>
  <div class="progress-wrap">
    <div class="progress-fill" style="width:<?= $rate ?>%"></div>
  </div>
  <div class="flex-between mt-8">
    <span style="font-size:12px;color:var(--muted)"><?= $taken ?> doses taken</span>
    <span style="font-size:12px;color:var(--muted)"><?= $missed ?> missed</span>
  </div>
</div>
<?php endif; ?>

<!-- FILTER TABS -->
<div style="display:flex;gap:8px;margin-bottom:18px" class="fade-up-3">
  <a href="history.php?filter=all"    class="btn <?= $filter==='all'    ?'btn-primary':'btn-ghost' ?> btn-sm">All (<?= $total ?>)</a>
  <a href="history.php?filter=taken"  class="btn <?= $filter==='taken'  ?'btn-primary':'btn-ghost' ?> btn-sm">Taken (<?= $taken ?>)</a>
  <a href="history.php?filter=missed" class="btn <?= $filter==='missed' ?'btn-primary':'btn-ghost' ?> btn-sm">Missed (<?= $missed ?>)</a>
</div>

<!-- TABLE -->
<div class="table-card fade-up-4">
  <?php if($history_count===0): ?>
    <div class="empty">
      <img src="assets/images/empty.jpg" alt="No history">
      <h3>No records found</h3>
      <p>Your dose history will appear here once you start marking doses from the Alerts page.</p>
      <a href="alerts.php" class="btn btn-primary btn-sm mt-8">Go to Alerts</a>
    </div>
  <?php else: ?>
    <table>
      <thead>
        <tr><th>Medicine</th><th>Dosage</th><th>Scheduled</th><th>Taken At</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php while($h=mysqli_fetch_assoc($history)): ?>
        <tr>
          <td>
            <div class="flex-center gap-8">
              <span class="med-dot" style="background:<?= htmlspecialchars($h['color']) ?>"></span>
              <strong style="font-family:'Outfit',sans-serif"><?= htmlspecialchars($h['name']) ?></strong>
            </div>
          </td>
          <td><span class="badge badge-green"><?= htmlspecialchars($h['dosage']) ?></span></td>
          <td style="font-size:13px;color:var(--body)"><?= date('d M Y, h:i A',strtotime($h['schedules_time'])) ?></td>
          <td style="font-size:13px;color:var(--muted)"><?= $h['taken_at'] ? date('d M Y, h:i A',strtotime($h['taken_at'])) : '—' ?></td>
          <td>
            <?php if($h['status']==='taken'): ?>
              <span class="badge badge-green">Taken</span>
            <?php elseif($h['status']==='missed'): ?>
              <span class="badge badge-red">Missed</span>
            <?php else: ?>
              <span class="badge badge-yellow">Pending</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php include 'includes/dashboard_footer.php'; ?>
