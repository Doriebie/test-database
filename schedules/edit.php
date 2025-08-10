<?php

// before updating, fetch old row
$old = $conn->query("SELECT * FROM schedules WHERE schedule_id=$id")->fetch_assoc();
$old_json = json_encode($old);

// perform update (prepared)
$stmt = $conn->prepare("UPDATE schedules SET section_id=?, instructor_id=?, day_of_week=?, start_time=?, end_time=?, room_number=?, status=? WHERE schedule_id=?");
// bind and execute...
// after successful update:
$new_row = $conn->query("SELECT * FROM schedules WHERE schedule_id=$id")->fetch_assoc();
$new_json = json_encode($new_row);
$h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Updated','schedules', ?, ?, ?, ?)");
$user = 'System';
$h->bind_param("isss",$id,$old_json,$new_json,$user);
$h->execute();
