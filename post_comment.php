<?php
include 'config.php';
$post_id = $_POST['post_id'];
$comment = mysqli_real_escape_string($conn, $_POST['comment']);
mysqli_query($conn, "INSERT INTO comments (post_id, user_id, comment) VALUES ($post_id, $user_id, '$comment')");
header("Location: index.php");
?>