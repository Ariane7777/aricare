<?php
require_once 'database/connection.php';
include 'includes/dashboard_header.php';
$uid = $_SESSION['user_id'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='add') {
    $med_id = (int)$_POST['medicine_id'];
    $time   = mysqli_real_escape_string($conn, $_POST['sch_time']);
    $days   = mysqli_real_escape_string($conn, $_POST['days']);
    if (!$med_id || !$time) { $error='Please select a medicine and a time.'; }
    else {
        $sql = "INSERT INTO schedules(medicine_id,user_id,sch_time,days_of_weeks) VALUES($med_id,$uid,'$time','$days')";
        if (mysqli_query($conn,$sql)) {
            $sid = mysqli_insert_id($conn);
            mysqli_query($conn,"INSERT INTO alerts(user_id,medicine_id,schedule_id,alerts_time,status) VALUES($uid,$med_id,$sid,'$time','active')");
            $success='Schedule saved successfully.';
        } else { $error='Could not save schedule.'; }
    }
}
if (isset($_GET['delete'])) {
    $id=(int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM schedules WHERE id=$id AND user_id=$uid");
    $success='Schedule removed.';
}

$meds   = mysqli_query($conn,"SELECT * FROM medicines WHERE user_id=$uid ORDER BY name");
if (!$meds) {
    error_log('Schedule meds query failed: '.mysqli_error($conn));
    $meds = mysqli_query($conn,"SELECT NULL AS id,NULL AS user_id,NULL AS name,NULL AS dosage,NULL AS frequency,NULL AS instructions,NULL AS color,NULL AS created_at WHERE 0");
}
$meds_count = mysqli_num_rows($meds);

$scheds = mysqli_query($conn,"SELECT s.*,m.name as mname,m.dosage,m.color FROM schedules s JOIN medicines m ON s.medicine_id=m.id WHERE s.user_id=$uid ORDER BY s.sch_time ASC");
if (!$scheds) {
    error_log('Schedule scheds query failed: '.mysqli_error($conn));
    $scheds = mysqli_query($conn,"SELECT NULL AS id,NULL AS medicine_id,NULL AS user_id,NULL AS sch_time,NULL AS days_of_week,NULL AS created_at,NULL AS mname,NULL AS dosage,NULL AS color WHERE 0");
}
$scheds_count = mysqli_num_rows($scheds);

$pre    = isset($_GET['med_id']) ? (int)$_GET['med_id'] : 0;
?>

<div class="flex-between mb-32">
  <div>
    <h1 class="page-title">Schedule</h1>
    <p class="page-sub">Set the exact times you take each medicine.</p>
  </div>
  <?php if($meds_count>0): ?>
  <button class="btn btn-primary" onclick="openModal('addModal')">Add Schedule</button>
  <?php endif; ?>
</div>

<?php if($success): ?><div class="flash flash-success"><?= $success ?></div><?php endif; ?>
<?php if($error):   ?><div class="flash flash-error"><?= $error ?></div><?php endif; ?>

<?php if($meds_count===0): ?>
<div class="card" style="text-align:center;padding:60px 24px">
  <img src="assets/images/empty.jpg" style="width:110px;margin:0 auto 18px" alt="">
  <h3 style="margin-bottom:8px">No medicines added yet</h3>
  <p style="color:var(--muted);margin-bottom:20px">You need to add medicines before you can create a schedule.</p>
  <a href="medicines.php" class="btn btn-primary">Add Medicines First</a>
</div>
<?php else: ?>

<div class="table-card fade-up">
  <?php if($scheds_count===0): ?>
    <div class="empty">
      <img src="assets/images/empty.jpg" alt="No schedules">
      <h3>No schedules yet</h3>
      <p>Set up dose times for your medicines so AriCare knows when to remind you.</p>
      <button class="btn btn-primary btn-sm mt-8" onclick="openModal('addModal')">Add First Schedule</button>
    </div>
  <?php else: ?>
    <table>
      <thead>
        <tr><th>Medicine</th><th>Dose Time</th><th>Days</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while($s=mysqli_fetch_assoc($scheds)): ?>
        <tr>
          <td>
            <div class="flex-center gap-8">
              <span class="med-dot" style="background:<?= htmlspecialchars($s['color']) ?>"></span>
              <div>
                <div style="font-weight:700;font-family:'Outfit',sans-serif"><?= htmlspecialchars($s['mname']) ?></div>
                <div style="font-size:12px;color:var(--faint)"><?= htmlspecialchars($s['dosage']) ?></div>
              </div>
            </div>
          </td>
          <td>
            <span style="font-family:'Outfit',sans-serif;font-size:16px;font-weight:800;color:var(--green)">
              <?= date('h:i A', strtotime($s['sch_time'])) ?>
            </span>
          </td>
          <td><span class="badge badge-blue"><?= htmlspecialchars(ucfirst($s['days_of_weeks'])) ?></span></td>
          <td>
            <a href="schedule.php?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Remove this schedule?')">Remove</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<!-- MODAL -->
<div class="overlay" id="addModal">
  <div class="modal-box">
    <div class="modal-top">
      <h3>Add Schedule</h3>
      <button class="modal-close-btn" onclick="closeModal('addModal')">&#x2715;</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-group">
        <label class="form-label">Medicine *</label>
        <select name="medicine_id" class="form-control" required>
          <option value="">Choose a medicine...</option>
          <?php if ($meds_count > 0) { mysqli_data_seek($meds,0); } while($m=mysqli_fetch_assoc($meds)): ?>
          <option value="<?= $m['id'] ?>" <?= $pre==$m['id']?'selected':'' ?>>
            <?= htmlspecialchars($m['name']) ?> — <?= htmlspecialchars($m['dosage']) ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Dose time *</label>
          <input type="time" name="sch_time" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Days</label>
          <select name="days" class="form-control">
            <option value="daily">Every Day</option>
            <option value="weekdays">Weekdays Only</option>
            <option value="weekends">Weekends Only</option>
            <option value="Mon,Wed,Fri">Mon, Wed, Fri</option>
            <option value="Tue,Thu">Tue &amp; Thu</option>
          </select>
        </div>
      </div>
      <div class="flex gap-12 mt-8">
        <button type="submit" class="btn btn-primary" style="flex:1">Save Schedule</button>
        <button type="button" class="btn btn-outline" onclick="closeModal('addModal')" style="flex:1">Cancel</button>
      </div>
    </form>
  </div>
</div>

<?php endif; ?>

<script>
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
<?php if($pre): ?>openModal('addModal');<?php endif; ?>
<?php if($error && $_SERVER['REQUEST_METHOD']==='POST'): ?>openModal('addModal');<?php endif; ?>
</script>

<?php include 'includes/dashboard_footer.php'; ?>
