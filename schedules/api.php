<?php
// schedules/api.php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

$user = 'System'; // replace with session username if available

if ($action === 'get') {
    // fetch single schedule by id
    $id = intval($_GET['id'] ?? 0);
    $stmt = $conn->prepare("SELECT * FROM schedules WHERE schedule_id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res = $stmt->get_result();
    echo json_encode($res->fetch_assoc() ?: []);
    exit;
}

if ($action === 'create' || $action === 'update') {
    // collect & validate
    $section_id = intval($_POST['section_id'] ?? 0);
    $instructor_id = isset($_POST['instructor_id']) && $_POST['instructor_id'] !== '' ? intval($_POST['instructor_id']) : null;
    $day = $_POST['day_of_week'] ?? '';
    $start = $_POST['start_time'] ?? '';
    $end = $_POST['end_time'] ?? '';
    $room = $_POST['room_number'] ?? null;
    $status = $_POST['status'] ?? 'Available';

    if (!$section_id || !$day || !$start || !$end) {
        echo json_encode(['success'=>false,'message'=>'Missing required fields']);
        exit;
    }

    if ($action === 'create') {
        // insert
        $stmt = $conn->prepare("INSERT INTO schedules (section_id, instructor_id, day_of_week, start_time, end_time, room_number, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssss", $section_id, $instructor_id, $day, $start, $end, $room, $status);
        if ($stmt->execute()) {
            $new_id = $stmt->insert_id;
            $new_row = $conn->query("SELECT * FROM schedules WHERE schedule_id=$new_id")->fetch_assoc();
            $new_json = json_encode($new_row);
            $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Inserted','schedules', ?, NULL, ?, ?)");
            $h->bind_param("iss", $new_id, $new_json, $user);
            $h->execute();
            echo json_encode(['success'=>true,'message'=>'Created','id'=>$new_id]);
        } else {
            echo json_encode(['success'=>false,'message'=>$stmt->error]);
        }
        exit;
    } else {
        // update
        $id = intval($_POST['schedule_id'] ?? 0);
        if (!$id) { echo json_encode(['success'=>false,'message'=>'Missing id']); exit; }

        // fetch old
        $old = $conn->query("SELECT * FROM schedules WHERE schedule_id=$id")->fetch_assoc();
        $old_json = json_encode($old);

        $stmt = $conn->prepare("UPDATE schedules SET section_id=?, instructor_id=?, day_of_week=?, start_time=?, end_time=?, room_number=?, status=? WHERE schedule_id=?");
        $stmt->bind_param("iisssssi", $section_id, $instructor_id, $day, $start, $end, $room, $status, $id);
        if ($stmt->execute()) {
            $new_row = $conn->query("SELECT * FROM schedules WHERE schedule_id=$id")->fetch_assoc();
            $new_json = json_encode($new_row);
            $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Updated','schedules', ?, ?, ?, ?)");
            $h->bind_param("isss", $id, $old_json, $new_json, $user);
            $h->execute();
            echo json_encode(['success'=>true,'message'=>'Updated']);
        } else {
            echo json_encode(['success'=>false,'message'=>$stmt->error]);
        }
        exit;
    }
}

if ($action === 'delete') {
    $id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
    if (!$id) { echo json_encode(['success'=>false,'message'=>'Missing id']); exit; }
    $old = $conn->query("SELECT * FROM schedules WHERE schedule_id=$id")->fetch_assoc();
    if ($old) {
        $old_json = json_encode($old);
        $h = $conn->prepare("INSERT INTO section_schedule_history (action_type, changed_table, record_id, old_value, new_value, changed_by) VALUES ('Deleted','schedules', ?, ?, NULL, ?)");
        $h->bind_param("iss", $id, $old_json, $user);
        $h->execute();
    }
    $stmt = $conn->prepare("DELETE FROM schedules WHERE schedule_id=?");
    $stmt->bind_param("i",$id);
    if ($stmt->execute()) echo json_encode(['success'=>true,'message'=>'Deleted']);
    else echo json_encode(['success'=>false,'message'=>$stmt->error]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Invalid action']);
