<?php
require_once 'database/connection.php';
include 'includes/dashboard_header.php';
$uid = $_SESSION['user_id'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='add') {
    $name  = trim(mysqli_real_escape_string($conn,$_POST['name']));
    $dos   = trim(mysqli_real_escape_string($conn,$_POST['dosage']));
    $freq  = trim(mysqli_real_escape_string($conn,$_POST['frequency']));
    $inst  = trim(mysqli_real_escape_string($conn,$_POST['instructions']));
    $col   = mysqli_real_escape_string($conn,$_POST['color']);
    if (!$name||!$dos||!$freq) { $error='Name, dosage and frequency are required.'; }
    else {
        if(mysqli_query($conn,"INSERT INTO medicines(user_id,name,dosage,frequency,instructions,color) VALUES($uid,'$name','$dos','$freq','$inst','$col')"))
            $success="Medicine '$name' added successfully.";
        else $error='Could not save. Please try again.';
    }
}
if (isset($_GET['delete'])) {
    $id=(int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM medicines WHERE id=$id AND user_id=$uid");
    $success='Medicine removed.';
}
$meds = mysqli_query($conn,"SELECT * FROM medicines WHERE user_id=$uid ORDER BY created_at DESC");
if (!$meds) {
    error_log('Medicines query failed: '.mysqli_error($conn));
    $meds = mysqli_query($conn,"SELECT NULL AS id,NULL AS user_id,NULL AS name,NULL AS dosage,NULL AS frequency,NULL AS instructions,NULL AS color,NULL AS created_at WHERE 0");
}
$meds_count = mysqli_num_rows($meds);
$colors=['#2D9E6A','#3A85C8','#F07A3A','#6B4FAF','#D94F4F','#E09B10','#00A896','#C0415A'];
?>

<div class="flex-between mb-32">
  <div>
    <h1 class="page-title">My Medicines</h1>
    <p class="page-sub">Manage all your medications in one place.</p>
  </div>
  <button class="btn btn-primary" onclick="openModal('addModal')">Add Medicine</button>
</div>

<?php if($success): ?><div class="flash flash-success"><?= $success ?></div><?php endif; ?>
<?php if($error):   ?><div class="flash flash-error"><?= $error ?></div><?php endif; ?>

<div class="table-card fade-up">
<?php if($meds_count===0): ?>
  <div class="empty">
    <img src="assets/images/empty.jpg" alt="No medicines">
    <h3>No medicines added yet</h3>
    <p>Add your first medicine to get started tracking your medication schedule.</p>
    <button class="btn btn-primary btn-sm mt-8" onclick="openModal('addModal')">Add First Medicine</button>
  </div>
<?php else: ?>
  <table>
    <thead>
      <tr><th>Medicine</th><th>Dosage</th><th>Frequency</th><th>Instructions</th><th>Added</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php while($m=mysqli_fetch_assoc($meds)): ?>
      <tr>
        <td>
          <div class="flex-center gap-8">
            <span class="med-dot" style="background:<?= htmlspecialchars($m['color']) ?>"></span>
            <strong style="font-family:'Outfit',sans-serif"><?= htmlspecialchars($m['name']) ?></strong>
          </div>
        </td>
        <td><span class="badge badge-green"><?= htmlspecialchars($m['dosage']) ?></span></td>
        <td style="font-size:13px;color:var(--body)"><?= htmlspecialchars($m['frequency']) ?></td>
        <td style="font-size:13px;color:var(--muted)"><?= htmlspecialchars($m['instructions']?:'—') ?></td>
        <td style="font-size:12px;color:var(--faint)"><?= date('d M Y',strtotime($m['created_at'])) ?></td>
        <td>
          <div class="flex-center gap-8">
            <a href="schedule.php?med_id=<?= $m['id'] ?>" class="btn btn-ghost btn-sm">Schedule</a>
            <a href="medicines.php?delete=<?= $m['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Delete <?= htmlspecialchars($m['name']) ?>?')">Delete</a>
          </div>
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
      <h3>Add New Medicine</h3>
      <button class="modal-close-btn" onclick="closeModal('addModal')">&#x2715;</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-group">
        <label class="form-label">Medicine name *</label>
        <input type="text" name="name" class="form-control" placeholder="e.g. Paracetamol" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Dosage *</label>
          <input type="text" name="dosage" class="form-control" placeholder="e.g. 500mg" required>
        </div>
        <div class="form-group">
          <label class="form-label">Frequency *</label>
          <select name="frequency" class="form-control" required>
            <option value="">Select...</option>
            <option>1x daily</option><option>2x daily</option><option>3x daily</option>
            <option>Every 8 hours</option><option>Weekly</option><option>As needed</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Instructions</label>
        <input type="text" name="instructions" class="form-control" placeholder="e.g. Take with food">
      </div>
      <div class="form-group">
        <label class="form-label">Colour tag</label>
        <div class="color-picker" id="colorPicker">
          <?php foreach($colors as $i=>$c): ?>
          <span class="color-swatch <?= $i===0?'selected':'' ?>" style="background:<?= $c ?>"
                data-color="<?= $c ?>" onclick="pickColor(this)"></span>
          <?php endforeach; ?>
        </div>
        <input type="hidden" name="color" id="colorInput" value="<?= $colors[0] ?>">
      </div>
      <div class="flex gap-12 mt-8">
        <button type="submit" class="btn btn-primary" style="flex:1">Save Medicine</button>
        <button type="button" class="btn btn-outline" onclick="closeModal('addModal')" style="flex:1">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function pickColor(el) {
  document.querySelectorAll('.color-swatch').forEach(s=>s.classList.remove('selected'));
  el.classList.add('selected');
  document.getElementById('colorInput').value = el.dataset.color;
}
<?php if($error && $_SERVER['REQUEST_METHOD']==='POST'): ?>openModal('addModal');<?php endif; ?>
</script>

<?php include 'includes/dashboard_footer.php'; ?>
