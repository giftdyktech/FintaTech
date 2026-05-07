<?php
$host = 'localhost';
$db = 'finta_tech';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");

$first = true;
while ($row = $result->fetch_assoc()) {
  $photo = $row['photo'] ?: 'https://i.pravatar.cc/100';
  $active = $first ? 'active' : '';
  $stars = str_repeat('⭐', $row['rating']) . str_repeat('☆', 5 - $row['rating']);

  echo "
  <div class='carousel-item $active'>
    <div class='card mx-auto' style='max-width: 500px;'>
      <div class='card-body text-center'>
        <img src='{$photo}' class='rounded-circle mb-3' width='60' height='60' style='object-fit:cover;'>
        <p class='card-text'>“{$row['message']}”</p>
        <div class='text-warning mb-2'>{$stars}</div>
        <h5 class='card-title mb-0'>{$row['name']}</h5>
        <small class='text-muted'>Posted on {$row['created_at']}</small>
      </div>
    </div>
  </div>";
  $first = false;
}
$conn->close();
?>
