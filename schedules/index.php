<?php
// schedules/index.php
require_once __DIR__ . '/../config/db.php';

// fetch table rows for server-side display
$q = $conn->query("
SELECT sc.*, s.section_name, s.section_code, p.program_name, d.department_name, i.full_name as instructor
FROM schedules sc
JOIN sections s ON sc.section_id=s.section_id
JOIN programs p ON s.program_id=p.program_id
JOIN departments d ON p.department_id=d.department_id
LEFT JOIN instructors i ON sc.instructor_id=i.instructor_id
ORDER BY d.department_name, p.program_name, s.section_name, FIELD(sc.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')
");
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name");
$instructors = $conn->query("SELECT * FROM instructors ORDER BY full_name");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Schedules</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="container mt-4">
  <h3>Schedules <button id="btnAdd" class="btn btn-primary btn-sm">Add Schedule</button> <a class="btn btn-secondary btn-sm" href="../index.php">Back</a></h3>

  <table class="table table-bordered table-sm">
    <thead><tr><th>ID</th><th>Department</th><th>Program</th><th>Section</th><th>Day</th><th>Time</th><th>Room</th><th>Instructor</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody id="tblBody">
      <?php while($r = $q->fetch_assoc()): ?>
      <tr data-id="<?= $r['schedule_id'] ?>">
        <td><?= $r['schedule_id'] ?></td>
        <td><?= htmlspecialchars($r['department_name']) ?></td>
        <td><?= htmlspecialchars($r['program_name']) ?></td>
        <td><?= htmlspecialchars($r['section_name'] . ' (' . $r['section_code'] . ')') ?></td>
        <td><?= $r['day_of_week'] ?></td>
        <td><?= substr($r['start_time'],0,5) ?> - <?= substr($r['end_time'],0,5) ?></td>
        <td><?= htmlspecialchars($r['room_number']) ?></td>
        <td><?= htmlspecialchars($r['instructor']) ?></td>
        <td><?= $r['status'] ?></td>
        <td>
          <button class="btn btn-sm btn-warning btn-edit" data-id="<?= $r['schedule_id'] ?>">Edit</button>
          <button class="btn btn-sm btn-danger btn-delete" data-id="<?= $r['schedule_id'] ?>">Delete</button>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <!-- Modal Form -->
  <div class="modal" tabindex="-1" id="formModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="schedForm">
          <div class="modal-header"><h5 class="modal-title" id="modalTitle">Add Schedule</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <input type="hidden" name="schedule_id" id="schedule_id">
            <div class="mb-2">
              <label>Department</label>
              <select id="department" class="form-control">
                <option value="">-- Select dept --</option>
                <?php while($d = $departments->fetch_assoc()): ?>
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
              <select name="section_id" id="section" class="form-control" required></select>
            </div>
            <div class="row">
              <div class="col-6 mb-2">
                <label>Day</label>
                <select name="day_of_week" class="form-control" required>
                  <option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option><option>Saturday</option><option>Sunday</option>
                </select>
              </div>
              <div class="col-3 mb-2">
                <label>Start</label>
                <input type="time" name="start_time" class="form-control" required>
              </div>
              <div class="col-3 mb-2">
                <label>End</label>
                <input type="time" name="end_time" class="form-control" required>
              </div>
            </div>
            <div class="mb-2">
              <label>Room</label>
              <input type="text" name="room_number" class="form-control">
            </div>
            <div class="mb-2">
              <label>Instructor</label>
              <select name="instructor_id" class="form-control">
                <option value="">-- none --</option>
                <?php
                // reset and fetch instructors
                $ins = $conn->query("SELECT * FROM instructors ORDER BY full_name");
                while ($i = $ins->fetch_assoc()): ?>
                  <option value="<?= $i['instructor_id'] ?>"><?= htmlspecialchars($i['full_name']) ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="mb-2">
              <label>Status</label>
              <select name="status" class="form-control" required>
                <option>Available</option><option>Not Available</option>
              </select>
            </div>
            <div id="formErr" class="alert alert-danger d-none"></div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
            <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  $(function(){
    const modal = new bootstrap.Modal(document.getElementById('formModal'));
    const api = 'api.php';

    // Dept -> Program
    $('#department').on('change', function(){
      const dept = $(this).val();
      $('#program').html('<option>Loading...</option>');
      $('#section').html('<option>Select program first</option>');
      if(!dept) { $('#program').html(''); return; }
      $.getJSON('../ajax/get_programs.php',{department_id:dept}, function(data){
        let opt = '<option value="">-- select program --</option>';
        $.each(data, (i,row)=> opt += `<option value="${row.program_id}">${row.program_name}</option>`);
        $('#program').html(opt);
      });
    });

    // Program -> Section
    $('#program').on('change', function(){
      const prog = $(this).val();
      $('#section').html('<option>Loading...</option>');
      if(!prog) { $('#section').html(''); return; }
      $.getJSON('../ajax/get_sections.php',{program_id:prog}, function(data){
        let opt = '<option value="">-- select section --</option>';
        $.each(data, (i,row)=> opt += `<option value="${row.section_id}">${row.section_name} (${row.section_code})</option>`);
        $('#section').html(opt);
      });
    });

    // Add button
    $('#btnAdd').click(function(){
      $('#schedForm')[0].reset();
      $('#schedule_id').val('');
      $('#modalTitle').text('Add Schedule');
      $('#formErr').addClass('d-none').text('');
      modal.show();
    });

    // Edit click: fetch data
    $(document).on('click','.btn-edit', function(){
      const id = $(this).data('id');
      $.getJSON(api, {action:'get', id:id}, function(data){
        if(!data) { alert('Not found'); return; }
        $('#schedule_id').val(data.schedule_id);
        // populate selects: set department -> program -> section
        // first, find the program_id for this section
        // we'll fetch section info server side: we can do a small query for program via ajax get_sections? simpler: get section's program server-side via separate small endpoint.
        // for simplicity, we'll set department/program/section via server-driven mapping:
        // Fetch program id and dept via sections join endpoint (quick hack by getting program id from DOM not stored). To keep it simple here, we'll fetch section details using AJAX on a tiny endpoint:
        $.getJSON('../ajax/get_section_info.php',{section_id:data.section_id}, function(s){
          $('#department').val(s.department_id).trigger('change');
          // wait until programs loaded, then set
          const setProg = function(){
            $('#program').val(s.program_id).trigger('change');
            setTimeout(function(){
              $('#section').val(data.section_id);
            }, 200);
          };
          // small delay to wait programs loaded
          setTimeout(setProg, 300);
        });

        $('select[name=day_of_week]').val(data.day_of_week);
        $('input[name=start_time]').val(data.start_time);
        $('input[name=end_time]').val(data.end_time);
        $('input[name=room_number]').val(data.room_number);
        $('select[name=instructor_id]').val(data.instructor_id);
        $('select[name=status]').val(data.status);
        $('#modalTitle').text('Edit Schedule');
        modal.show();
      });
    });

    // Save (create/update)
    $('#schedForm').submit(function(e){
      e.preventDefault();
      $('#formErr').addClass('d-none').text('');
      const formData = $(this).serialize() + '&action=' + ($('#schedule_id').val() ? 'update' : 'create');
      $.post(api, formData, function(resp){
        if(resp.success) location.reload();
        else $('#formErr').removeClass('d-none').text(resp.message || 'Error');
      }, 'json').fail(function(xhr){
        $('#formErr').removeClass('d-none').text('Request failed');
      });
    });

    // Delete
    $(document).on('click','.btn-delete', function(){
      if(!confirm('Delete this schedule?')) return;
      const id = $(this).data('id');
      $.post(api, {action:'delete', id:id}, function(resp){
        if(resp.success) location.reload();
        else alert('Error: ' + resp.message);
      }, 'json');
    });

    // Cancel button
    $('#cancelBtn').click(()=> modal.hide());
  });
  </script>
</body>
</html>
