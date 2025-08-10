<?php
require_once __DIR__ . '/../config/db.php';
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name");
?>
<div class="modal fade" id="instructorModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="instructorForm" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add Instructor</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div id="formErr" class="alert alert-danger d-none"></div>
        <div class="mb-2"><label>Full name</label><input name="full_name" class="form-control" required></div>
        <div class="mb-2"><label>Email</label><input name="email" type="email" class="form-control"></div>
        <div class="mb-2"><label>Contact</label><input name="contact_number" class="form-control"></div>
        <div class="mb-2">
          <label>Department</label>
          <select name="department_id" class="form-control"><option value="">--none--</option>
            <?php while($d=$departments->fetch_assoc()): ?>
              <option value="<?= $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary" type="submit">Save</button><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button></div>
    </form>
  </div>
</div>

<script>
$(function(){
  $('#instructorForm').submit(function(e){
    e.preventDefault(); $('#formErr').addClass('d-none');
    $.post('save.php', $(this).serialize() + '&action=create', function(resp){
      if(resp.success) location.reload(); else $('#formErr').removeClass('d-none').text(resp.message||'Error');
    }, 'json').fail(()=> $('#formErr').removeClass('d-none').text('Request failed'));
  });
});
</script>
