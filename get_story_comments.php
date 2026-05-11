<?php
include 'config.php';
header('Content-Type: application/json');

$story_id = (int)$_GET['story_id'];
$comments = mysqli_query($conn, "SELECT c.*, u.name, u.avatar FROM story_comments c JOIN users u ON c.user_id = u.id WHERE c.story_id = $story_id ORDER BY c.created_at ASC");

$data = [];
while($row = mysqli_fetch_assoc($comments)) {
    $data[] = [
        'name' => htmlspecialchars($row['name']),
        'comment' => htmlspecialchars($row['comment']),
        'avatar' => $row['avatar'],
        'time' => date('h:i A', strtotime($row['created_at']))
    ];
}
echo json_encode($data);
?>