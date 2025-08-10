<?php
require_once __DIR__ . '/../config/db.php';
$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM sections WHERE section_id=$id");
$row = $res->fetch_assoc();
$programs = $conn->query("SELECT p.program_id, p.program_name, d.department_name FROM programs p JOIN departments d ON p.department_id=d.department_id ORDER BY d.department_name, p.program_name");

if ($_SERVER['REQUEST_METHOD']=='POST'){
    $program_id = intval($_POST['program_id']);
    $code = trim($_POST['section_code']);
    $name = trim($_POST['section_name']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE sections SET program_id=?, section_code=?, section_name=?, status=? WHERE section_id=?");
    $stmt->bind_param("isssi",$program_id,$code,$name,$status,$id);
    if ($stmt->execute()) header("Location: index.php"); else $err = $stmt->error;
}
?>
<!DOCTYPE html><html><head><title>Edit Section</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container mt-4">
<h3>Edit Section</h3>
<?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post">
  <div class="mb-3"><label>Program</label>
    <select name="program_id" class="form-control" required>
      <?php while($p=$programs->fetch_assoc()): ?>
        <option value="<?= $p['program_id'] ?>" <?= $p['program_id']==$row['program_id'] ? 'selected':'' ?>><?= htmlspecialchars($p['department_name'] . ' - ' . $p['program_name']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="mb-3"><label>Section Code</label><input name="section_code" class="form-control" required value="<?= htmlspecialchars($row['section_code']) ?>"></div>
  <div class="mb-3"><label>Section Name</label><input name="section_name" class="form-control" required value="<?= htmlspecialchars($row['section_name']) ?>"></div>
  <div class="mb-3"><label>Status</label>
    <select name="status" class="form-control" required>
      <option <?= $row['status']=='Available' ? 'selected':'' ?>>Available</option>
      <option <?= $row['status']=='Not Available' ? 'selected':'' ?>>Not Available</option>
    </select>
  </div>
  <button class="btn btn-primary">Update</button> <a href="index.php" class="btn btn-secondary">Back</a>
</form>
</body></html>
