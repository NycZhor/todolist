<?php
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $done = $_GET['done'] ?? 1; // kalau mau toggle (1 = selesai, 0 = belum)
    $conn->query("UPDATE tasks SET done = $done WHERE id = $id");
}

header('Location: index.php');
exit;
?>
