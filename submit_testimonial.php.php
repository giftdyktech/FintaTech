<?php
include 'db.php'; // Connect to your DB

$name = $_POST['name'];
$message = $_POST['message'];
$rating = intval($_POST['rating']);
$imagePath = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir);

    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $imageName;

    $imageType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($imageType, $allowedTypes)) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        }
    }
}

$stmt = $conn->prepare("INSERT INTO testimonials (name, message, rating, image, approved) VALUES (?, ?, ?, ?, 0)");
$stmt->bind_param("ssis", $name, $message, $rating, $imagePath);
$stmt->execute();
$stmt->close();

echo "<script>alert('Thank you for your testimonial! It will be published after approval.'); window.location.href='index.html';</script>";
?>
