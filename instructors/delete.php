<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
if(!$id){ echo "Missing id"; exit; }
$user = $_SESSION['username'] ?? 'System';
$old = $conn->query("SELECT * FROM instructors WHERE instructor_id=$id")->fetch_assoc();
if($old){
  $old_json = json_encode($old);
  $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Deleted','instructors', ?, ?, NULL, ?)");
  $h->bind_param("iss",$id,$old_json,$user);
  $h->execute();
}
$stmt = $conn->prepare("DELETE FROM instructors WHERE instructor_id=?");
$stmt->bind_param("i",$id);
if($stmt->execute()) echo "success"; else echo $stmt->error;
