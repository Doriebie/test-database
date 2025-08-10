<?php
require_once __DIR__ . '/../config/db.php';
$sid = intval($_GET['section_id'] ?? 0); // not used directly here, keep flexible
$student_id = intval($_GET['student_id'] ?? 0);

$stmt = $conn->prepare("
  SELECT st.*, p.program_id, p.program_name, d.department_id, d.department_name
  FROM students st
  LEFT JOIN programs p ON st.program_id = p.program_id
  LEFT JOIN departments d ON p.department_id = d.department_id
  WHERE st.student_id = ?
");
$stmt->bind_param("i",$student_id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc() ?: [];
header('Content-Type: application/json');
echo json_encode($data);
