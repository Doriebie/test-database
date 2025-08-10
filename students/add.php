<?php
require_once __DIR__ . '/../config/db.php';
// Load departments for cascading dropdowns
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name");
?>
<div class="modal fade" id="studentModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="studentForm" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div id="formErr" class="alert alert-danger d-none"></div>
        <div class="mb-2"><label>Student Number</label><input name="student_number" class="form-control" required></div>
        <div class="mb-2"><label>Full name</label><input name="full_name" class="form-control" required></div>
        <div class="mb-2"><label>Email</label><input name="email" type="email" class="form-control"></div>
        <div class="mb-2"><label>Contact</label><input name="contact_number" class="form-control"></div>

        <div class="mb-2">
          <label>Department</label>
          <select id="department" class="form-control"><option value="">--select dept--</option>
            <?php while($d=$departments->fetch_assoc()): ?>
              <option value="<?= $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-2">
          <label>Program</label>
          <select id="program" class="form-control"></select>
        </div>
        <div class="mb-2">
          <label>Section</label>
          <select name="section_id" id="section" class="form-control"></select>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" type="submit">Save</button>
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
$(function(){
  // load programs when dept changes
  $('#department').on('change', function(){
    const d = $(this).val();
    $('#program').html('<option>Loading...</option>'); $('#section').html('');
    if(!d){ $('#program').html(''); return; }
    $.getJSON('../../ajax/get_programs.php',{department_id:d}, function(data){
      let opt = '<option value="">--select program--</option>';
      $.each(data,(i,row)=> opt += `<option value="${row.program_id}">${row.program_name}</option>`);
      $('#program').html(opt);
    });
  });

  $('#program').on('change', function(){
    const p = $(this).val();
    $('#section').html('<option>Loading...</option>');
    if(!p){ $('#section').html(''); return; }
    $.getJSON('../../ajax/get_sections.php',{program_id:p}, function(data){
      let opt = '<option value="">--select section--</option>';
      $.each(data,(i,row)=> opt += `<option value="${row.section_id}">${row.section_name} (${row.section_code})</option>`);
      $('#section').html(opt);
    });
  });

  $('#studentForm').submit(function(e){
    e.preventDefault();
    $('#formErr').addClass('d-none').text('');
    $.post('save.php', $(this).serialize() + '&action=create', function(resp){
      if(resp.success){ location.reload(); } else { $('#formErr').removeClass('d-none').text(resp.message || 'Error'); }
    }, 'json').fail(()=> $('#formErr').removeClass('d-none').text('Request failed'));
  });
});
</script>
