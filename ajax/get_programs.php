<?php
require_once __DIR__ . '/../config/db.php';
$dept = isset($_GET['department_id']) ? intval($_GET['department_id']) : 0;
$stmt = $conn->prepare("SELECT program_id, program_name FROM programs WHERE department_id=? ORDER BY program_name");
$stmt->bind_param("i",$dept);
$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($r = $res->fetch_assoc()) $data[] = $r;
header('Content-Type: application/json');
echo json_encode($data);
