<?php
include 'config.php';
$following_id = $_GET['user_id'];
$check = mysqli_query($conn, "SELECT * FROM followers WHERE follower_id=$user_id AND following_id=$following_id");
if(mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "DELETE FROM followers WHERE follower_id=$user_id AND following_id=$following_id");
} else {
    mysqli_query($conn, "INSERT INTO followers (follower_id, following_id) VALUES ($user_id, $following_id)");
    mysqli_query($conn, "INSERT INTO notifications (user_id, type, message) VALUES ($following_id, 'follow', '{$current_user['name']} started following you!')");
}
header("Location: profile.php?id=$following_id");
?>