<?php
session_start();
require '../db.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $jobId = intval($_GET['id']);

  // Optional: check if job exists before deleting
  $check = $conn->prepare("SELECT id FROM jobs WHERE id = ?");
  $check->bind_param("i", $jobId);
  $check->execute();
  $result = $check->get_result();

  if ($result->num_rows > 0) {
    $delete = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $delete->bind_param("i", $jobId);
    $delete->execute();
    header("Location: dashb.php?deleted=1");
    exit;
  } else {
    header("Location: dashb.php?error=notfound");
    exit;
  }
} else {
  header("Location: dashb.php?error=invalid");
  exit;
}
?>
