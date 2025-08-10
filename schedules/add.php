<?php
require_once __DIR__ . '/../config/db.php';
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name");
$instructors = $conn->query("SELECT * FROM instructors ORDER BY full_name");

if ($_SERVER['REQUEST_METHOD']=='POST'){
    $section_id = intval($_POST['section_id']);
    $instructor_id = $_POST['instructor_id'] ? intval($_POST['instructor_id']): null;
    $day = $_POST['day_of_week'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];
    $room = trim($_POST['room_number']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("INSERT INTO schedules (section_id, instructor_id, day_of_week, start_time, end_time, room_number, status) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("iisssss",$section_id, $instructor_id, $day, $start, $end, $room, $status);
    if ($stmt->execute()) {
        $new_id = $stmt->insert_id;
        // insert into history
        $new_value = json_encode([
            'section_id'=>$section_id,'day_of_week'=>$day,'start_time'=>$start,'end_time'=>$end,'room_number'=>$room,'status'=>$status
        ]);
        $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Created','schedules', ?, NULL, ?, ?)");
        $user = 'System'; // change as needed
        $h->bind_param("iss",$new_id,$new_value,$user);
        $h->execute();
        header("Location: index.php");
        exit;
    } else $err = $stmt->error;
}
?>
<!DOCTYPE html><html>
<head>
  <title>Add Schedule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="container mt-4">
<h3>Add Schedule</h3>
<?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post" id="scheduleForm">
  <div class="row">
    <div class="col-md-4 mb-3">
      <label>Department</label>
      <select id="department" class="form-control">
        <option value="">Select...</option>
        <?php while($d=$departments->fetch_assoc()): ?>
          <option value="<?= $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label>Program</label>
      <select id="program" class="form-control">
        <option value="">Select department first</option>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label>Section</label>
      <select name="section_id" id="section" class="form-control" required>
        <option value="">Select program first</option>
      </select>
    </div>
  </div>

  <div class="row">
    <div class="col-md-3 mb-3"><label>Day of Week</label>
      <select name="day_of_week" class="form-control" required>
        <option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option><option>Saturday</option><option>Sunday</option>
      </select>
    </div>
    <div class="col-md-3 mb-3"><label>Start Time</label><input type="time" name="start_time" class="form-control" required></div>
    <div class="col-md-3 mb-3"><label>End Time</label><input type="time" name="end_time" class="form-control" required></div>
    <div class="col-md-3 mb-3"><label>Room</label><input name="room_number" class="form-control"></div>
  </div>

  <div class="mb-3">
    <label>Instructor (optional)</label>
    <select name="instructor_id" class="form-control">
      <option value="">-- none --</option>
      <?php while($i=$instructors->fetch_assoc()): ?>
        <option value="<?= $i['instructor_id'] ?>"><?= htmlspecialchars($i['full_name']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control" required>
      <option>Available</option>
      <option>Not Available</option>
    </select>
  </div>

  <button class="btn btn-primary">Save</button>
  <a class="btn btn-secondary" href="index.php">Back</a>
</form>

<script>
$(function(){
  $('#department').on('change', function(){
    var dept = $(this).val();
    $('#program').html('<option>Loading...</option>');
    $('#section').html('<option>Select program first</option>');
    if(!dept) { $('#program').html('<option value="">Select department first</option>'); return; }
    $.getJSON('../ajax/get_programs.php',{department_id:dept}, function(data){
      var opt = '<option value="">Select...</option>';
      $.each(data, function(i,row){ opt += '<option value="'+row.program_id+'">'+row.program_name+'</option>'; });
      $('#program').html(opt);
    });
  });

  $('#program').on('change', function(){
    var prog = $(this).val();
    $('#section').html('<option>Loading...</option>');
    if(!prog) { $('#section').html('<option value="">Select program first</option>'); return; }
    $.getJSON('../ajax/get_sections.php',{program_id:prog}, function(data){
      var opt = '<option value="">Select...</option>';
      $.each(data, function(i,row){ opt += '<option value="'+row.section_id+'">'+row.section_name+' ('+row.section_code+')</option>'; });
      $('#section').html(opt);
    });
  });
});
</script>

</body></html>
