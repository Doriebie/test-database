<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM programs WHERE program_id=$id");
$row = $res->fetch_assoc();
$deps = $conn->query("SELECT * FROM departments ORDER BY department_name");
if ($_SERVER['REQUEST_METHOD']=='POST'){
    $dept = intval($_POST['department_id']);
    $name = trim($_POST['program_name']);
    $stmt = $conn->prepare("UPDATE programs SET department_id=?, program_name=? WHERE program_id=?");
    $stmt->bind_param("isi",$dept,$name,$id);
    if ($stmt->execute()) header("Location: index.php"); else $err = $stmt->error;
}
?>
<!DOCTYPE html><html><head><title>Edit Program</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container mt-4">
<h3>Edit Program</h3>
<?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post">
  <div class="mb-3"><label>Department</label>
    <select name="department_id" class="form-control" required>
      <?php while($d=$deps->fetch_assoc()): ?>
        <option value="<?= $d['department_id'] ?>" <?= $d['department_id']==$row['department_id'] ? 'selected':'' ?>><?= htmlspecialchars($d['department_name']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="mb-3"><label>Program Name</label><input name="program_name" class="form-control" required value="<?= htmlspecialchars($row['program_name']) ?>"></div>
  <button class="btn btn-primary">Update</button> <a href="index.php" class="btn btn-secondary">Back</a>
</form>
</body></html>
