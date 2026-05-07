<?php
session_start();
if (!isset($_SESSION["admin"])) { header("Location: admin_login.php"); exit; }

$conn = new mysqli("localhost", "your_user", "your_pass", "fintatech");
if (isset($_GET["approve"])) {
    $conn->query("UPDATE testimonial SET status='approved' WHERE id=" . intval($_GET["approve"]));
}
if (isset($_GET["delete"])) {
    $conn->query("DELETE FROM testimonial WHERE id=" . intval($_GET["delete"]));
}
$result = $conn->query("SELECT * FROM testimonial WHERE status='pending'");
?>

<h2>Pending Testimonials</h2>
<?php while($row = $result->fetch_assoc()): ?>
  <div>
    <strong><?= $row['name'] ?></strong> (<?= $row['rating'] ?>/5): <?= $row['message'] ?><br>
    <img src="<?= $row['image'] ?>" style="width:80px;"><br>
    <a href="?approve=<?= $row['id'] ?>">✅ Approve</a> |
    <a href="?delete=<?= $row['id'] ?>">❌ Delete</a>
    <hr>
  </div>
<?php endwhile; ?>
