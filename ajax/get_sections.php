<?php
require_once __DIR__ . '/../config/db.php';
$prog = isset($_GET['program_id']) ? intval($_GET['program_id']) : 0;
$stmt = $conn->prepare("SELECT section_id, section_code, section_name FROM sections WHERE program_id=? AND status='Available' ORDER BY section_name");
$stmt->bind_param("i",$prog);
$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($r = $res->fetch_assoc()) $data[] = $r;
header('Content-Type: application/json');
echo json_encode($data);
