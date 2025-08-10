<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');
$action = $_POST['action'] ?? '';
$user = $_SESSION['username'] ?? 'System';

if(!in_array($action,['create','update'])) { echo json_encode(['success'=>false,'message'=>'Invalid']); exit; }

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? null);
$contact = trim($_POST['contact_number'] ?? null);
$dept = isset($_POST['department_id']) && $_POST['department_id']!=='' ? intval($_POST['department_id']) : null;

if(!$full_name) { echo json_encode(['success'=>false,'message'=>'Full name required']); exit; }

if($action === 'create'){
  $stmt = $conn->prepare("INSERT INTO instructors (full_name, email, contact_number, department_id) VALUES (?,?,?,?)");
  $stmt->bind_param("sssi",$full_name,$email,$contact,$dept);
  if($stmt->execute()){
    $new_id = $stmt->insert_id;
    $new_row = $conn->query("SELECT * FROM instructors WHERE instructor_id=$new_id")->fetch_assoc();
    $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Inserted','instructors', ?, NULL, ?, ?)");
    $new_json = json_encode($new_row);
    $h->bind_param("iss",$new_id,$new_json,$user);
    $h->execute();
    echo json_encode(['success'=>true,'id'=>$new_id]);
  } else echo json_encode(['success'=>false,'message'=>$stmt->error]);
  exit;
}

if($action === 'update'){
  $id = intval($_POST['instructor_id'] ?? 0);
  if(!$id){ echo json_encode(['success'=>false,'message'=>'Missing id']); exit; }
  $old = $conn->query("SELECT * FROM instructors WHERE instructor_id=$id")->fetch_assoc();
  $old_json = json_encode($old);
  $stmt = $conn->prepare("UPDATE instructors SET full_name=?, email=?, contact_number=?, department_id=? WHERE instructor_id=?");
  $stmt->bind_param("sssii",$full_name,$email,$contact,$dept,$id);
  if($stmt->execute()){
    $new_row = $conn->query("SELECT * FROM instructors WHERE instructor_id=$id")->fetch_assoc();
    $new_json = json_encode($new_row);
    $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Updated','instructors', ?, ?, ?, ?)");
    $h->bind_param("isss",$id,$old_json,$new_json,$user);
    $h->execute();
    echo json_encode(['success'=>true]);
  } else echo json_encode(['success'=>false,'message'=>$stmt->error]);
  exit;
}
