<?php
require_once __DIR__ . '/../config/db.php'; // adjust path if different
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Students</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="container mt-4">
  <div class="d-flex justify-content-between align-items-center">
    <h3>Students</h3>
    <div>
      <button id="btnAdd" class="btn btn-primary btn-sm">Add Student</button>
      <a href="../index.php" class="btn btn-secondary btn-sm">Back</a>
    </div>
  </div>

  <div id="alertBox" class="mt-3"></div>

  <table class="table table-bordered table-sm mt-3">
    <thead class="table-light">
      <tr><th>#</th><th>Student No</th><th>Full Name</th><th>Program</th><th>Section</th><th>Contact</th><th>Actions</th></tr>
    </thead>
    <tbody id="tblBody"></tbody>
  </table>

  <!-- modal container -->
  <div id="modalContainer"></div>

<script>
$(function(){
  function loadList(){
    $.get('fetch.php', function(html){ $('#tblBody').html(html); });
  }
  loadList();

  // open add modal
  $('#btnAdd').click(function(){
    $.get('add.php', function(html){ $('#modalContainer').html(html); var m = new bootstrap.Modal($('#studentModal')[0]); m.show(); });
  });

  // open edit modal
  $(document).on('click','.btn-edit', function(){
    const id = $(this).data('id');
    $.get('edit.php',{id:id}, function(html){ $('#modalContainer').html(html); var m = new bootstrap.Modal($('#studentModal')[0]); m.show(); });
  });

  // delete
  $(document).on('click','.btn-delete', function(){
    if(!confirm('Delete this student?')) return;
    const id = $(this).data('id');
    $.post('delete.php',{id:id}, function(resp){
      if(resp.trim()==='success') loadList();
      else alert(resp);
    });
  });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
