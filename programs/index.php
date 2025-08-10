<?php
require_once __DIR__ . '/../config/db.php';
$q = $conn->query("SELECT p.*, d.department_name FROM programs p JOIN departments d ON p.department_id=d.department_id ORDER BY d.department_name, p.program_name");
?>
<!DOCTYPE html><html><head><title>Programs</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container mt-4">
<h3>Programs <a href="add.php" class="btn btn-sm btn-primary">Add</a> <a href="../index.php" class="btn btn-sm btn-secondary">Back</a></h3>
<table class="table table-bordered"><thead><tr><th>ID</th><th>Department</th><th>Program</th><th>Actions</th></tr></thead><tbody>
<?php while($r=$q->fetch_assoc()): ?>
<tr>
  <td><?= $r['program_id'] ?></td>
  <td><?= htmlspecialchars($r['department_name']) ?></td>
  <td><?= htmlspecialchars($r['program_name']) ?></td>
  <td><a class="btn btn-sm btn-warning" href="edit.php?id=<?= $r['program_id'] ?>">Edit</a>
      <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $r['program_id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
</tr>
<?php endwhile; ?>
</tbody></table>
</body></html>
