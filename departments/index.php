<?php
require_once __DIR__ . '/../config/db.php';
$res = $conn->query("SELECT * FROM departments ORDER BY department_name");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Departments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h3>Departments <a href="add.php" class="btn btn-sm btn-primary">Add</a> <a href="../index.php" class="btn btn-sm btn-secondary">Back</a></h3>
  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Name</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($r = $res->fetch_assoc()): ?>
        <tr>
          <td><?= $r['department_id'] ?></td>
          <td><?= htmlspecialchars($r['department_name']) ?></td>
          <td>
            <a class="btn btn-sm btn-warning" href="edit.php?id=<?= $r['department_id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $r['department_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
