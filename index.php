<?php
require_once "config.php";

// Tambah task
if (isset($_POST['add'])) {
    $task = trim($_POST['task']);
    if ($task != "") {
        $stmt = $conn->prepare("INSERT INTO tasks (task, created_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $task);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: index.php");
    exit;
}

// Tandai selesai
if (isset($_GET['done'])) {
    $id = $_GET['done'];
    $conn->query("UPDATE tasks SET done = 1 WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Edit
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $task = $_POST['task'];
    $conn->query("UPDATE tasks SET task = '$task' WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Ambil data
$result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>To-Do List</title>
  <link rel="stylesheet" href="mantap.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <h1>To-Do List</h1>

    <form method="POST" class="add-form">
      <input type="text" name="task" placeholder="Masukkan tugas baru" autocomplete="off">
      <button type="submit" name="add" class="add-btn"><i class="fa fa-plus"></i> Tambah</button>
    </form>

    <ul>
      <?php while($row = $result->fetch_assoc()): ?>
        <li>
        <div class="task-text">
        <div class="task-info">
        <span class="task-title"><?= htmlspecialchars($row['task']) ?></span>
        <div class="task-meta">
            <small class="tanggal"><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></small>
            <?php if (isset($row['done']) && $row['done']): ?>
            <small class="status selesai">✔ Selesai</small>
            <?php else: ?>
            <small class="status belum">Belum selesai</small>
            <?php endif; ?>
        </div>
        </div>
    </div>

    <div class="action-buttons">
        <?php if (!$row['done']): ?>
        <a href="index.php?done=<?= $row['id'] ?>" class="done-btn"><i class="fa fa-check"></i></a>
        <?php endif; ?>
        <a href="#" class="edit-btn" onclick="editTask(<?= $row['id'] ?>, '<?= htmlspecialchars($row['task'], ENT_QUOTES) ?>')"><i class="fa fa-pen"></i></a>
        <a href="index.php?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Yakin mau hapus?')"><i class="fa fa-trash"></i></a>
    </div>
    </li>
      <?php endwhile; ?>
    </ul>

    <form id="editForm" method="POST" style="display:none;">
      <input type="hidden" name="id" id="editId">
      <input type="text" name="task" id="editTask">
      <button type="submit" name="edit" class="add-btn">Simpan</button>
    </form>
  </div>

  <script>
    function editTask(id, text) {
      document.getElementById('editId').value = id;
      document.getElementById('editTask').value = text;
      document.getElementById('editForm').style.display = 'block';
      window.scrollTo(0, 0);
    }
  </script>
</body>
</html>
