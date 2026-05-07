<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';

// 🔐 Get and validate file & job IDs
$file_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$job_id  = isset($_GET['job']) ? intval($_GET['job']) : 0;

if ($file_id <= 0 || $job_id <= 0) {
  header("Location: upload_file.php?id=$job_id&error=invalid");
  exit;
}

// 🔍 Fetch file details from DB
$stmt = $conn->prepare("SELECT file_path FROM uploads WHERE id = ?");
$stmt->bind_param("i", $file_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  header("Location: upload_file.php?id=$job_id&error=notfound");
  exit;
}

$file = $result->fetch_assoc();
$file_path = "../uploads/" . $file['file_path'];

// 🧹 Delete file from server
if (file_exists($file_path)) {
  unlink($file_path);
}

// ❌ Delete from database
$delete_stmt = $conn->prepare("DELETE FROM uploads WHERE id = ?");
$delete_stmt->bind_param("i", $file_id);
$delete_stmt->execute();

// ✅ Redirect back to the job upload page with success message
header("Location: upload_file.php?id=$job_id&deleted=1");
exit;
?>
