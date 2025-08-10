<?php
require_once __DIR__ . '/../config/db.php';
$sid = intval($_GET['section_id'] ?? 0);
$stmt = $conn->prepare("SELECT s.section_id, s.section_name, s.section_code, p.program_id, p.program_name, d.department_id, d.department_name
                        FROM sections s
                        JOIN programs p ON s.program_id=p.program_id
                        JOIN departments d ON p.department_id=d.department_id
                        WHERE s.section_id=?");
$stmt->bind_param("i",$sid);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc() ?: [];
header('Content-Type: application/json');
echo json_encode($data);
