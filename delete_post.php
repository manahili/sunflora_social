<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Check if post belongs to current user
$check = mysqli_query($conn, "SELECT * FROM posts WHERE id = $post_id AND user_id = $user_id");
if(mysqli_num_rows($check) > 0) {
    $post = mysqli_fetch_assoc($check);
    
    // Delete image file
    $image_path = "uploads/" . $post['image'];
    if(file_exists($image_path)) {
        unlink($image_path);
    }
    
    // Delete post from database
    mysqli_query($conn, "DELETE FROM posts WHERE id = $post_id");
}

header("Location: index.php");
exit();
?>