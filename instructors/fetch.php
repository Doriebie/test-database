<?php
require_once __DIR__ . '/../config/db.php';
$sql = "SELECT i.*, d.department_name FROM instructors i LEFT JOIN departments d ON d.department_id=i.department_id ORDER BY i.full_name";
$res = $conn->query($sql);
$out = '';
if ($res->num_rows === 0) {
  $out = '<tr><td colspan="6" class="text-center">No instructors found.</td></tr>';
} else {
  while($r = $res->fetch_assoc()){
    $id = $r['instructor_id'];
    $out .= "<tr id='row-$id'>
      <td>{$id}</td>
      <td>".htmlspecialchars($r['full_name'])."</td>
      <td>".htmlspecialchars($r['email'])."</td>
      <td>".htmlspecialchars($r['department_name'])."</td>
      <td>".htmlspecialchars($r['contact_number'])."</td>
      <td>
        <button class='btn btn-sm btn-warning btn-edit' data-id='{$id}'>Edit</button>
        <button class='btn btn-sm btn-danger btn-delete' data-id='{$id}'>Delete</button>
      </td>
    </tr>";
  }
}
echo $out;
