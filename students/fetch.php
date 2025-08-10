<?php
require_once __DIR__ . '/../config/db.php';
$sql = "SELECT st.student_id, st.student_number, st.full_name, st.program_id, st.section_id,
        p.program_name, s.section_name, s.section_code, st.contact_number
        FROM students st
        LEFT JOIN programs p ON st.program_id=p.program_id
        LEFT JOIN sections s ON st.section_id=s.section_id
        ORDER BY st.full_name";


$res = $conn->query($sql);
$out = '';
if ($res->num_rows === 0) {
  $out = '<tr><td colspan="7" class="text-center">No students found.</td></tr>';
} else {
  while($r = $res->fetch_assoc()){
    $id = $r['student_id'];
    $out .= "<tr id='row-$id'>
      <td>{$id}</td>
      <td>".htmlspecialchars($r['student_number'])."</td>
      <td>".htmlspecialchars($r['full_name'])."</td>
      <td>".htmlspecialchars($r['program_name'])."</td>
      <td>".htmlspecialchars(($r['section_name'] ? $r['section_name'].' ('.$r['section_code'].')' : ''))."</td>
      <td>".htmlspecialchars($r['contact_number'])."</td>
      <td>
        <button class='btn btn-sm btn-warning btn-edit' data-id='{$id}'>Edit</button>
        <button class='btn btn-sm btn-danger btn-delete' data-id='{$id}'>Delete</button>
      </td>
    </tr>";
  }
}
echo $out;
