<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM departments WHERE department_id=$id");
$row = $res->fetch_assoc();
if ($_SERVER['REQUEST_METHOD']=='POST'){
    $name = trim($_POST['department_name']);
    $stmt = $conn->prepare("UPDATE departments SET department_name=? WHERE department_id=?");
    $stmt->bind_param("si",$name,$id);
    if ($stmt->execute()) header("Location: index.php");
    else $err = $stmt->error;
}
?>
<!DOCTYPE html><html><head><title>Edit Dept</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
  <h3>Edit Department</h3>
  <?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
  <form method="post">
    <div class="mb-3"><label>Name</label><input name="department_name" class="form-control" required value="<?= htmlspecialchars($row['department_name']) ?>"></div>
    <button class="btn btn-primary">Update</button> <a href="index.php" class="btn btn-secondary">Back</a>
  </form>
</body></html>
