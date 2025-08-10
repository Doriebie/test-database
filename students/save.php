<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');
$action = $_POST['action'] ?? '';
$user = $_SESSION['username'] ?? 'System';

if (!in_array($action,['create','update'])) { echo json_encode(['success'=>false,'message'=>'Invalid']); exit; }

$student_number = trim($_POST['student_number'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? null);
$contact = trim($_POST['contact_number'] ?? null);
$program_id = isset($_POST['program_id']) && $_POST['program_id']!=='' ? intval($_POST['program_id']) : null;
$section_id = isset($_POST['section_id']) && $_POST['section_id']!=='' ? intval($_POST['section_id']) : null;

if (!$student_number || !$full_name) { echo json_encode(['success'=>false,'message'=>'Student number and name required']); exit; }

if ($action === 'create') {
  $stmt = $conn->prepare("INSERT INTO students (student_number, full_name, email, contact_number, program_id, section_id) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param("ssssii",$student_number,$full_name,$email,$contact,$program_id,$section_id);
  if ($stmt->execute()){
    $new_id = $stmt->insert_id;
    $new_row = $conn->query("SELECT * FROM students WHERE student_id=$new_id")->fetch_assoc();
    $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Inserted','students', ?, NULL, ?, ?)");
    $new_json = json_encode($new_row);
    $h->bind_param("iss",$new_id,$new_json,$user);
    $h->execute();
    echo json_encode(['success'=>true,'id'=>$new_id]);
  } else echo json_encode(['success'=>false,'message'=>$stmt->error]);
  exit;
}

if ($action === 'update') {
  $id = intval($_POST['student_id'] ?? 0);
  if(!$id){ echo json_encode(['success'=>false,'message'=>'Missing id']); exit; }
  $old = $conn->query("SELECT * FROM students WHERE student_id=$id")->fetch_assoc();
  $old_json = json_encode($old);
  $stmt = $conn->prepare("UPDATE students SET student_number=?, full_name=?, email=?, contact_number=?, program_id=?, section_id=? WHERE student_id=?");
  $stmt->bind_param("ssssiii",$student_number,$full_name,$email,$contact,$program_id,$section_id,$id);
  if ($stmt->execute()){
    $new_row = $conn->query("SELECT * FROM students WHERE student_id=$id")->fetch_assoc();
    $new_json = json_encode($new_row);
    $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Updated','students', ?, ?, ?, ?)");
    $h->bind_param("isss",$id,$old_json,$new_json,$user);
    $h->execute();
    echo json_encode(['success'=>true]);
  } else echo json_encode(['success'=>false,'message'=>$stmt->error]);
  exit;
}
