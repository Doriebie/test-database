<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_GET['instructor_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM instructors WHERE instructor_id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc() ?: [];
header('Content-Type: application/json');
echo json_encode($data);
