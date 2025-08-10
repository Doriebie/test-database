<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc() ?: [];
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name");
?>
<div class="modal fade" id="studentModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="studentForm" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Edit Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="student_id" value="<?= $data['student_id'] ?>">
        <div id="formErr" class="alert alert-danger d-none"></div>
        <div class="mb-2"><label>Student Number</label><input name="student_number" class="form-control" required value="<?= htmlspecialchars($data['student_number']) ?>"></div>
        <div class="mb-2"><label>Full name</label><input name="full_name" class="form-control" required value="<?= htmlspecialchars($data['full_name']) ?>"></div>
        <div class="mb-2"><label>Email</label><input name="email" type="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>"></div>
        <div class="mb-2"><label>Contact</label><input name="contact_number" class="form-control" value="<?= htmlspecialchars($data['contact_number']) ?>"></div>

        <div class="mb-2">
          <label>Department</label>
          <select id="department" class="form-control"><option value="">--select dept--</option>
            <?php while($d=$departments->fetch_assoc()): ?>
              <option value="<?= $d['department_id'] ?>" <?= ($d['department_id']==($data['program_id']?null:null))? 'selected':'' ?>><?= htmlspecialchars($d['department_name']) ?></option>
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
        <button class="btn btn-primary" type="submit">Update</button>
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
$(function(){
  const currentProgram = <?= json_encode($data['program_id'] ?? null) ?>;
  const currentSection = <?= json_encode($data['section_id'] ?? null) ?>;

  $('#department').on('change', function(){
    const d = $(this).val();
    $('#program').html('<option>Loading...</option>'); $('#section').html('');
    if(!d){ $('#program').html(''); return; }
    $.getJSON('../../ajax/get_programs.php',{department_id:d}, function(data){
      let opt = '<option value="">--select program--</option>';
      $.each(data,(i,row)=> opt += `<option value="${row.program_id}">${row.program_name}</option>`);
      $('#program').html(opt);
      if(currentProgram) $('#program').val(currentProgram).trigger('change');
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
      if(currentSection) $('#section').val(currentSection);
    });
  });

  // Trigger initial fill: we need to know program->department mapping.
  if(currentProgram){
    // fetch program's department id
    $.getJSON('../../ajax/get_programs.php', function(){ /* no-op fallback */ });
    // simpler: use get_programs by looping departments until program found — but to keep code robust, use server endpoint get_program_info if available.
    $.getJSON('../../ajax/get_section_info.php',{section_id: currentSection}, function(s){
      if(s.department_id) {
        $('#department').val(s.department_id).trigger('change');
      } else {
        // fallback: just trigger change to load none
        $('#department').trigger('change');
      }
    });
  }

  $('#studentForm').submit(function(e){
    e.preventDefault();
    $('#formErr').addClass('d-none').text('');
    $.post('save.php', $(this).serialize() + '&action=update', function(resp){
      if(resp.success){ location.reload(); } else { $('#formErr').removeClass('d-none').text(resp.message || 'Error'); }
    }, 'json').fail(()=> $('#formErr').removeClass('d-none').text('Request failed'));
  });
});
</script>
