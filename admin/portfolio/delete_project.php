<?php
include_once '../../db.php'; // This should define $conn as a MySQLi connection
// include_once '../admin_auth.php';


 

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Fetch image name
    $stmt = $conn->prepare("SELECT image FROM portfolio_projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $project = $result->fetch_assoc();

        // Delete image from folder
        $imagePath = "../../assets/uploads/" . $project['image'];
        if (!empty($project['image']) && file_exists($imagePath)) {
            unlink($imagePath);
        }

        // Delete from database
        $del = $conn->prepare("DELETE FROM portfolio_projects WHERE id = ?");
        $del->bind_param("i", $id);
        $del->execute();
    }

    header("Location: view_projects.php?msg=Project+Deleted");
    exit();
} else {
    header("Location: view_projects.php?msg=Invalid+ID");
    exit();
}
 


// delete_project.php


?>

 