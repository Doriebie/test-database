<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_GET['id']);
$old = $conn->query("SELECT * FROM schedules WHERE schedule_id=$id")->fetch_assoc();
if($old){
  $old_json = json_encode($old);
  $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Deleted','schedules', ?, ?, NULL, ?)");
  $user = 'System';
  $h->bind_param("iss",$id,$old_json,$user);
  $h->execute();
}
$conn->query("DELETE FROM schedules WHERE schedule_id=$id");
header("Location: index.php");
