<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_GET['id']);
$conn->query("DELETE FROM departments WHERE department_id=$id");
header("Location: index.php");
