<?php
include 'db.php';

if (isset($_GET['id']) && isset($_GET['file'])) {

    $id = $_GET['id'];
    $file = $_GET['file'];

    // Delete file from uploads folder
    $filePath = "uploads/" . $file;
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    // Delete record from database
    mysqli_query($conn, "DELETE FROM materials WHERE id = $id");

    // Redirect back to view page
    header("Location: view.php");
    exit();
} else {
    echo "Invalid request";
}
?>
