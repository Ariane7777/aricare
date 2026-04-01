<?php
require_once 'database/connection.php';
include 'includes/dashboard_header.php';
$uid = $_SESSION['user_id'];

$meds   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM medicines WHERE user_id=$uid"))['c'];
$taken  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM history WHERE user_id=$uid AND status='taken' AND DATE(taken_at)=CURDATE()"))['c'];
$missed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM history WHERE user_id=$uid AND status='missed'"))['c'];
$scheds = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM schedules WHERE user_id=$uid"))['c'];

$today_q = mysqli_query($conn,"SELECT s.*,m.name,m.dosage,m.color,m.instructions FROM schedules s JOIN medicines m ON s.medicine_id=m.id WHERE s.user_id=$uid ORDER BY s.sch_time ASC");
if (!$today_q) {
    error_log('Dashboard today_q failed: '.mysqli_error($conn));
    $today_q = mysqli_query($conn,"SELECT NULL AS id,NULL AS medicine_id,NULL AS user_id,NULL AS sch_time,NULL AS days_of_week,NULL AS created_at,NULL AS name,NULL AS dosage,NULL AS color,NULL AS instructions WHERE 0");
}
$today_q_count = mysqli_num_rows($today_q);

$recent_q = mysqli_query($conn,"SELECT h.*,m.name,m.color FROM history h JOIN medicines m ON h.medicine_id=m.id WHERE h.user_id=$uid ORDER BY h.schedules_time DESC LIMIT 6");
if (!$recent_q) {
    error_log('Dashboard recent_q failed: '.mysqli_error($conn));
    $recent_q = mysqli_query($conn,"SELECT NULL AS id,NULL AS user_id,NULL AS medicine_id,NULL AS schedules_time,NULL AS taken_at,NULL AS status,NULL AS name,NULL AS color WHERE 0");
}
$recent_q_count = mysqli_num_rows($recent_q);

$total_hist = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM history WHERE user_id=$uid"))['c'];
$rate = $total_hist > 0 ? round(($taken_all = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM history WHERE user_id=$uid AND status='taken'"))['c']) / $total_hist * 100) : 0;
?>

<div class="flex-between mb-32">
  <div>
    <h1 class="page-title">Dashboard</h1>
    <p class="page-sub">Good <?php echo date('H') < 12 ? 'morning' : (date('H') < 18 ? 'afternoon' : 'evening') ?>, <strong><?php echo htmlspecialchars($_SESSION['user_name']) ?></strong>. Here is today's overview.</p>
  </div>
  <div class="page-actions">
    <a href="medicines.php" class="btn btn-primary btn-sm">Add Medicine</a>
  </div>
</div>

<!-- STATS -->
<div class="stats-row fade-up">
  <div class="stat-box">
    <div class="stat-box-top">
      <div>
        <div class="stat-value text-green"><?php echo $meds ?></div>
        <div class="stat-name">Active Medicines</div>
      </div>
      <div class="stat-box-icon" style="background:var(--green-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <rect x="2" y="8" width="16" height="7" rx="3.5" fill="#2D9E6A" opacity="0.9"/>
          <rect x="2" y="8" width="8" height="7" rx="3.5 0 0 3.5" fill="#2D9E6A" opacity="0.4"/>
          <rect x="9" y="5" width="2" height="10" rx="1" fill="#2D9E6A" opacity="0.8"/>
        </svg>
      </div>
    </div>
    <div class="stat-trend trend-up">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 9L5 5L8 7L11 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      Managed
    </div>
  </div>
  <div class="stat-box">
    <div class="stat-box-top">
      <div>
        <div class="stat-value text-green"><?php echo $taken ?></div>
        <div class="stat-name">Taken Today</div>
      </div>
      <div class="stat-box-icon" style="background:var(--green-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <circle cx="10" cy="10" r="8" stroke="#2D9E6A" stroke-width="1.8" fill="none"/>
          <path d="M6.5 10.5L9 13L13.5 7.5" stroke="#2D9E6A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
    </div>
    <div class="stat-trend trend-up">On track today</div>
  </div>
  <div class="stat-box">
    <div class="stat-box-top">
      <div>
        <div class="stat-value text-red"><?php echo $missed ?></div>
        <div class="stat-name">Doses Missed</div>
      </div>
      <div class="stat-box-icon" style="background:var(--red-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <circle cx="10" cy="10" r="8" stroke="#D94F4F" stroke-width="1.8" fill="none"/>
          <path d="M7 13L10 10M10 10L13 7M10 10L7 7M10 10L13 13" stroke="#D94F4F" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </div>
    </div>
    <div class="stat-trend trend-down">All time</div>
  </div>
  <div class="stat-box">
    <div class="stat-box-top">
      <div>
        <div class="stat-value" style="color:var(--purple)"><?php echo $rate ?>%</div>
        <div class="stat-name">Adherence Rate</div>
      </div>
      <div class="stat-box-icon" style="background:var(--purple-light)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <rect x="2" y="14" width="3.5" height="5" rx="1.2" fill="#6B4FAF"/>
          <rect x="7" y="10" width="3.5" height="9" rx="1.2" fill="#6B4FAF" opacity="0.7"/>
          <rect x="12" y="6"  width="3.5" height="13" rx="1.2" fill="#6B4FAF" opacity="0.5"/>
          <path d="M3 11 L5.5 7.5 L10 9.5 L16 4" stroke="#6B4FAF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
    </div>
    <div class="stat-trend <?php echo $rate >= 80 ? 'trend-up':'trend-down' ?>"><?php echo $rate >= 80 ? 'Great job!' : 'Needs improvement' ?></div>
  </div>
</div>

<!-- TWO COLUMN -->
<div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:22px" class="fade-up-2">

  <!-- TODAY SCHEDULE -->
  <div>
    <div class="flex-between mb-16">
      <h3 style="font-size:16px;font-family:'Outfit',sans-serif">Today's Schedule — <?php echo date('d F Y') ?></h3>
      <a href="schedule.php" class="btn btn-ghost btn-sm">View all</a>
    </div>
    <div class="table-card">
      <?php if ($today_q_count===0): ?>
        <div class="empty">
          <img src="assets/images/empty-state.svg" alt="No schedules">
          <h3>No schedule yet</h3>
          <p>Add medicines and set their times to see your daily plan here.</p>
          <a href="medicines.php" class="btn btn-primary btn-sm mt-8">Add Medicine</a>
        </div>
      <?php else: ?>
        <table>
          <thead><tr><th>Medicine</th><th>Dosage</th><th>Time</th><th>Days</th></tr></thead>
          <tbody>
            <?php while($s=mysqli_fetch_assoc($today_q)): ?>
            <tr>
              <td>
                <div class="flex-center gap-8">
                  <span class="med-dot" style="background:<?php echo htmlspecialchars($s['color']) ?>"></span>
                  <strong style="font-family:'Outfit',sans-serif"><?php echo htmlspecialchars($s['name']) ?></strong>
                </div>
              </td>
              <td><span class="badge badge-green"><?php echo htmlspecialchars($s['dosage']) ?></span></td>
              <td style="font-family:'Outfit',sans-serif;font-weight:700;color:var(--green)">
                <?php echo date('h:i A', strtotime($s['sch_time'])) ?>
              </td>
              <td><span class="badge badge-blue"><?php echo htmlspecialchars($s['days_of_weeks']) ?></span></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>

  <!-- RECENT ACTIVITY -->
  <div>
    <div class="flex-between mb-16">
      <h3 style="font-size:16px;font-family:'Outfit',sans-serif">Recent Activity</h3>
      <a href="history.php" class="btn btn-ghost btn-sm">View all</a>
    </div>
    <div class="table-card">
      <?php if ($recent_q_count===0): ?>
        <div class="empty">
          <img src="assets/images/empty-state.svg" alt="No history">
          <h3>No activity yet</h3>
          <p>Your dose log will appear here.</p>
        </div>
      <?php else: ?>
        <table>
          <thead><tr><th>Medicine</th><th>Status</th></tr></thead>
          <tbody>
            <?php while($h=mysqli_fetch_assoc($recent_q)): ?>
            <tr>
              <td>
                <div class="flex-center gap-8">
                  <span class="med-dot" style="background:<?php echo htmlspecialchars($h['color']) ?>"></span>
                  <div>
                    <div style="font-weight:700;font-size:13px;font-family:'Outfit',sans-serif"><?php echo htmlspecialchars($h['name']) ?></div>
                    <div style="font-size:11px;color:var(--faint)"><?php echo date('d M, h:i A', strtotime($h['schedules_time'])) ?></div>
                  </div>
                </div>
              </td>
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
  </div>
</div>

<!-- QUICK ACTIONS -->
<div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap" class="fade-up-3">
  <a href="medicines.php" class="btn btn-primary">Add Medicine</a>
  <a href="schedule.php"  class="btn btn-ghost">Set Schedule</a>
  <a href="alerts.php"    class="btn btn-ghost">View Alerts</a>
  <a href="history.php"   class="btn btn-ghost">View History</a>
</div>

<?php include 'includes/dashboard_footer.php'; ?>
