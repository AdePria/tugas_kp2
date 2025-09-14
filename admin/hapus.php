<?php
session_start();
include "../db.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php"); exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php"); exit;
}
$id = (int)$_GET['id'];

// Anda mungkin ingin mencegah penghapusan akun admin utama (opsional).
// contoh: if ($id === 1) { header("Location: index.php"); exit; }

$del = $conn->prepare("DELETE FROM admin WHERE id_admin = ?");
$del->bind_param("i", $id);
if ($del->execute()) {
    header("Location: index.php?msg=deleted");
    exit;
} else {
    header("Location: index.php?msg=error");
    exit;
}
