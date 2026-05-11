<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$profile_id = isset($_GET['id']) ? (int)$_GET['id'] : $user_id;
$profile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $profile_id"));
$user_posts = mysqli_query($conn, "SELECT * FROM posts WHERE user_id = $profile_id ORDER BY created_at DESC");
$followers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM followers WHERE following_id = $profile_id"));
$following = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM followers WHERE follower_id = $profile_id"));
$is_following = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM followers WHERE follower_id = $user_id AND following_id = $profile_id"));
$post_count = mysqli_num_rows($user_posts);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($profile['name']) ?> - Sunflora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= (isset($current_user['dark_mode']) && $current_user['dark_mode'] == 1) ? 'dark-mode' : '' ?>">

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="index.php" class="logo">🌻 Sunflora</a>
        <a href="index.php" class="back-btn">Back</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Profile Header -->
            <div class="profile-header text-center">
                <?php 
                $avatar_path = "uploads/" . ($profile['avatar'] ?? 'default.png');
                if(!empty($profile['avatar']) && file_exists($avatar_path)) { 
                ?>
                    <img src="<?= $avatar_path ?>" class="profile-avatar">
                <?php } else { ?>
                    <div class="profile-avatar d-flex align-items-center justify-content-center mx-auto" style="background: linear-gradient(135deg, #F9A825, #F57F17); color: white; font-size: 48px;">
                        <?= strtoupper(substr($profile['name'], 0, 1)) ?>
                    </div>
                <?php } ?>
                
                <h2 class="mt-3"><?= htmlspecialchars($profile['name']) ?></h2>
                <p class="text-muted">📍 <?= htmlspecialchars($profile['city'] ?? 'Not specified') ?></p>
                <p><?= nl2br(htmlspecialchars($profile['bio'] ?? '')) ?></p>
                
                <div class="d-flex justify-content-center gap-4 mb-3">
                    <div><strong><?= $post_count ?></strong> posts</div>
                    <div><strong><?= $followers ?></strong> followers</div>
                    <div><strong><?= $following ?></strong> following</div>
                </div>
                
                <?php if($profile_id != $user_id) { ?>
                    <a href="follow.php?user_id=<?= $profile_id ?>" class="btn-sunflower me-2"><?= $is_following ? 'Unfollow' : 'Follow' ?></a>
                    <a href="send_message.php?user_id=<?= $profile_id ?>" class="btn-outline-sunflower">Message</a>
                <?php } else { ?>
                    <a href="edit_profile.php" class="btn-sunflower">Edit Profile</a>
                <?php } ?>
            </div>
            
            <!-- Posts Section - YAHAN POSTS DIKHENGE -->
            <h4 class="mb-3"><i class="ri-image-line"></i> Posts</h4>
            <div class="row">
                <?php if(mysqli_num_rows($user_posts) > 0) {
                    while($post = mysqli_fetch_assoc($user_posts)) { ?>
                        <div class="col-md-4 mb-3">
                            <img src="uploads/<?= $post['image'] ?>" class="img-fluid rounded-3" style="height: 200px; width: 100%; object-fit: cover; cursor: pointer;" onclick="location.href='index.php'">
                        </div>
                    <?php }
                } else { ?>
                    <div class="col-12 text-center py-5">
                        <i class="ri-image-line" style="font-size: 64px; color: #ccc;"></i>
                        <p class="mt-3 text-muted">No posts yet.</p>
                        <?php if($profile_id == $user_id) { ?>
                            <a href="create_post.php" class="btn-sunflower mt-2">Create Your First Post</a>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>