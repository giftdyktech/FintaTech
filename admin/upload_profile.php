 <?php
session_start();
require '../db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$adminId = $_SESSION['admin_logged_in'];

if (isset($_FILES['profile']) && $_FILES['profile']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = mime_content_type($_FILES['profile']['tmp_name']);

    if (!in_array($fileType, $allowedTypes)) {
        echo "Unsupported image type.";
        exit;
    }

    $uploadDir = '../assets/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = uniqid('profile_', true) . '_' . basename($_FILES['profile']['name']);
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['profile']['tmp_name'], $targetPath)) {
        // Update image path in DB
        $stmt = $conn->prepare("UPDATE admin_users SET profile_image = ? WHERE id = ?");
        $stmt->bind_param("si", $targetPath, $adminId);
        $stmt->execute();

        // You can store it in session too if needed
        $_SESSION['admin_profile'] = $targetPath;
    } else {
        echo "Failed to move uploaded file.";
        exit;
    }
}

header("Location: dashboard.php");
exit;
?>
