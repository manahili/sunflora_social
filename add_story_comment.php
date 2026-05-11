<?php
include 'config.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $story_id = (int)$_POST['story_id'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
    mysqli_query($conn, "INSERT INTO story_comments (story_id, user_id, comment) VALUES ($story_id, $user_id, '$comment')");
    
    // Get story owner for notification
    $story = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM stories WHERE id = $story_id"));
    if($story['user_id'] != $user_id) {
        mysqli_query($conn, "INSERT INTO notifications (user_id, type, message) VALUES ({$story['user_id']}, 'story_comment', '{$current_user['name']} commented on your story!')");
    }
    
    echo json_encode(['success' => true]);
}
?>