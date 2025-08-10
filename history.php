<?php
require_once __DIR__ . '/config/db.php';
$q = $conn->query("SELECT * FROM section_schedule_history ORDER BY changed_at DESC LIMIT 200");
?>
<!DOCTYPE html><html><head><title>History</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container mt-4">
<h3>Change History</h3>
<table class="table table-sm table-bordered"><thead><tr><th>ID</th><th>Action</th><th>Table</th><th>Record</th><th>Old</th><th>New</th><th>By</th><th>At</th></tr></thead><tbody>
<?php while($r=$q->fetch_assoc()): ?>
<tr>
  <td><?= $r['history_id'] ?></td>
  <td><?= $r['action_type'] ?></td>
  <td><?= $r['changed_table'] ?></td>
  <td><?= $r['record_id'] ?></td>
  <td><pre style="white-space:pre-wrap"><?= htmlspecialchars($r['old_value']) ?></pre></td>
  <td><pre style="white-space:pre-wrap"><?= htmlspecialchars($r['new_value']) ?></pre></td>
  <td><?= htmlspecialchars($r['changed_by']) ?></td>
  <td><?= $r['changed_at'] ?></td>
</tr>
<?php endwhile; ?>
</tbody></table>
<a href="index.php" class="btn btn-secondary">Back</a>
</body></html>
