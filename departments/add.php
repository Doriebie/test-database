<?php
require_once __DIR__ . '/../config/db.php';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $name = trim($_POST['department_name']);
    $stmt = $conn->prepare("INSERT INTO departments (department_name) VALUES (?)");
    $stmt->bind_param("s",$name);
    if ($stmt->execute()) header("Location: index.php");
    else $err = $stmt->error;
}
?>
<!DOCTYPE html>
<html><head><title>Add Dept</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
  <h3>Add Department</h3>
  <?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
  <form method="post">
    <div class="mb-3"><label>Name</label><input name="department_name" class="form-control" required></div>
    <button class="btn btn-primary">Save</button> <a href="index.php" class="btn btn-secondary">Back</a>
  </form>
</body></html>
