<?php
require_once __DIR__ . '/../config/db.php';
$sql = "SELECT * from sections";

$res = $conn->query($sql);
$out = '';
if ($res->num_rows === 0) {
  $out = '<tr><td colspan="7" class="text-center">No students found.</td></tr>';
} else {
  while($r = $res->fetch_assoc()){
    $id = $r['section_id'];
    $out .= "<tr id='row-$id'>
      <td>{$id}</td>
      <td>".htmlspecialchars($r['program_name'])."</td>
      <td>".htmlspecialchars($r['section_code'])."</td>
      <td>".htmlspecialchars($r['section_name'])."</td>
      <td>".htmlspecialchars($r['status'])."</td>
      <td>
        <button class='btn btn-sm btn-warning btn-edit' data-id='{$id}'>Edit</button>
        <button class='btn btn-sm btn-danger btn-delete' data-id='{$id}'>Delete</button>
      </td>
    </tr>";
  }
}
echo $out;
