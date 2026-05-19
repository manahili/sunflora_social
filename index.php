<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

// Dark mode
$dark_mode = isset($_COOKIE['dark_mode']) ? 1 : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sunflora - Home</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="manifest" href="manifest.json">
    <style>

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        /* Yellow Sunflower Theme for Stories */
.story-container {
    background: linear-gradient(135deg, #FFF8F0, #FFF3E0);
    border: 1px solid #F9A825;
    border-radius: 25px;
    padding: 15px;
    margin-bottom: 25px;
    overflow-x: auto;
    display: flex;
    gap: 18px;
    max-width: 550px;
    margin-left: auto;
    margin-right: auto;
    scrollbar-width: thin;
    box-shadow: 0 5px 15px rgba(249,168,37,0.15);
}

.story-container::-webkit-scrollbar {
    height: 4px;
}

.story-container::-webkit-scrollbar-track {
    background: #FFE0B2;
    border-radius: 10px;
}

.story-container::-webkit-scrollbar-thumb {
    background: #F57F17;
    border-radius: 10px;
}

.story-item {
    text-align: center;
    cursor: pointer;
    min-width: 75px;
    transition: transform 0.2s;
}

.story-item:hover {
    transform: scale(1.05);
}

.story-circle {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #F9A825, #F57F17);
    padding: 3px;
    margin: 0 auto;
    box-shadow: 0 3px 10px rgba(245,127,23,0.3);
}

.story-inner {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: #F57F17;
    overflow: hidden;
}

.story-inner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.story-name {
    font-size: 11px;
    margin-top: 8px;
    color: #E65100;
    font-weight: 600;
    background: rgba(255,243,224,0.8);
    padding: 2px 8px;
    border-radius: 20px;
    display: inline-block;
}
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
            min-height: 100vh;
        }
        
        /* Navbar - Original Sunflower Colors */
        .navbar {
            background: linear-gradient(135deg, #F9A825, #F57F17);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }
        
        .search-bar {
            border-radius: 50px;
            padding: 8px 20px;
            border: none;
            width: 250px;
            outline: none;
            font-size: 14px;
        }
        
        .nav-icons a {
            color: white;
            font-size: 22px;
            margin-left: 18px;
            text-decoration: none;
        }
        
        /* Post Cards - Original */
        .post-card {
            background: white;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            max-width: 550px;
            margin-left: auto;
            margin-right: auto;
            transition: transform 0.2s;
        }
        
        .post-card:hover {
            transform: translateY(-3px);
        }
        
        .post-header {
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #F9A825;
        }
        
        .avatar-text {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #F9A825, #F57F17);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        
        .post-image {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
        }
        
        .post-actions {
            padding: 8px 16px;
            display: flex;
            gap: 18px;
        }
        
        .action-btn {
            background: none;
            border: none;
            font-size: 26px;
            cursor: pointer;
            transition: 0.2s;
            color: #555;
        }
        
        .action-btn:hover {
            transform: scale(1.08);
            color: #F57F17;
        }
        
        .likes-count {
            font-weight: 600;
            font-size: 14px;
            margin: 4px 16px;
            color: #333;
        }
        
        .post-caption {
            padding: 0 16px 10px 16px;
            font-size: 14px;
            color: #333;
        }
        
        .post-caption strong {
            font-weight: 600;
            margin-right: 6px;
            color: #F57F17;
        }
        
        .comments-section {
            padding: 10px 16px 15px 16px;
            background: #fafafa;
            border-top: 1px solid #efefef;
        }
        
        .comment {
            margin: 6px 0;
            font-size: 13px;
        }
        
        .comment strong {
            color: #F57F17;
            margin-right: 6px;
        }
        
        /* Stories - Original */
        .story-container {
            background: white;
            border-radius: 20px;
            padding: 15px;
            margin-bottom: 25px;
            overflow-x: auto;
            display: flex;
            gap: 18px;
            max-width: 550px;
            margin-left: auto;
            margin-right: auto;
            scrollbar-width: thin;
        }
        
        .story-container::-webkit-scrollbar {
            height: 4px;
        }
        
        .story-container::-webkit-scrollbar-thumb {
            background: #F57F17;
            border-radius: 10px;
        }
        
        .story-item {
            text-align: center;
            cursor: pointer;
            min-width: 75px;
            transition: transform 0.2s;
        }
        
        .story-item:hover {
            transform: scale(1.05);
        }
        
        .story-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #F9A825, #F57F17);
            padding: 3px;
            margin: 0 auto;
        }
        
        .story-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #F57F17;
            overflow: hidden;
        }
        
        .story-inner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .story-name {
            font-size: 11px;
            margin-top: 6px;
            color: #555;
            font-weight: 500;
        }
        
        /* Story Modal - Original Style */
        .story-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
        }
        
        .close-story {
            position: absolute;
            top: 20px;
            right: 20px;
            background: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            z-index: 100;
        }
        
        .edit-story-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: white;
            border: none;
            padding: 8px 18px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 500;
            z-index: 100;
            display: none;
        }
        
        .story-img {
            max-width: 90%;
            max-height: 70vh;
            border-radius: 20px;
            object-fit: contain;
        }
        
        .story-caption {
            position: absolute;
            bottom: 160px;
            left: 0;
            right: 0;
            text-align: center;
            color: white;
            font-size: 16px;
            background: rgba(0,0,0,0.5);
            padding: 8px;
            margin: 0 20px;
            border-radius: 50px;
        }
        
        .comments-panel {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.85);
            padding: 15px;
            max-height: 180px;
            overflow-y: auto;
        }
        
        .comment-text {
            color: white;
            margin-bottom: 10px;
            font-size: 13px;
        }
        
        .comment-input-area {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        .comment-input {
            flex: 1;
            padding: 10px;
            border-radius: 25px;
            border: none;
            outline: none;
        }
        
        .comment-send-btn {
            background: linear-gradient(135deg, #F9A825, #F57F17);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
        }
        
        .btn-sunflower {
            background: linear-gradient(135deg, #F9A825, #F57F17);
            border: none;
            color: white;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 50px;
            transition: 0.3s;
        }
        
        .btn-sunflower:hover {
            transform: scale(1.02);
            color: white;
        }
        
        @media (max-width: 768px) {
            .search-bar { width: 140px; font-size: 12px; }
            .post-card { margin: 0 12px 20px 12px; }
            .story-container { margin: 0 12px 20px 12px; }
        }
    </style>
</head>
<body class="<?= $dark_mode ? 'dark-mode' : '' ?>">

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="index.php" class="logo">🌻 Sunflora</a>
       
        <form action="search.php" method="GET" class="d-none d-md-block">
            <input type="text" name="q" class="search-bar" placeholder="🔍 Search users...">
        </form>
        <div class="nav-icons">
             <a href="create_post.php" class="btn-sunflower" style="padding: 3px 3px;">➕</a>
    <a href="create_story.php">✨</a>
    <a href="messages.php">💌</a>
    <a href="notifications.php">🎯</a>
    <a href="profile.php?id=<?= $user_id ?>">🌟</a>
    <a href="logout.php">🔒</a>
     <!-- Dark Mode Toggle Button -->
    <a href="dark_mode_toggle.php" class="dark-mode-toggle" style="font-size: 22px;">
        <?php if(isset($dark_mode) && $dark_mode == 1) { ?>
            ☀️
        <?php } else { ?>
            🌙
        <?php } ?>
    </a>
</div>
    </div>
</nav>

<div class="container mt-3">
  <!-- Stories Section -->
<!-- Stories Section -->
<?php
mysqli_query($conn, "DELETE FROM stories WHERE created_at < NOW() - INTERVAL 1 DAY");

// Apni latest story
$my_story = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM stories WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 1"));

// Dusron ki stories - User ki avatar bhi fetch karo
$stories = mysqli_query($conn, "SELECT s1.*, u.name, u.avatar FROM stories s1 
    JOIN users u ON s1.user_id = u.id 
    LEFT JOIN stories s2 ON s1.user_id = s2.user_id AND s1.created_at < s2.created_at 
    WHERE s2.id IS NULL AND s1.user_id != $user_id
    ORDER BY s1.created_at DESC 
    LIMIT 15");
?>

<div class="story-container">
    <!-- Your Story Button -->
    <div class="story-item" onclick="openMyStory()">
        <div class="story-circle">
            <div class="story-inner">
                <?php if($my_story && file_exists("uploads/".$my_story['image'])) { ?>
                    <img src="uploads/<?= $my_story['image'] ?>" style="width:100%;height:100%;object-fit:cover;">
                <?php } else { ?>
                    ✨
                <?php } ?>
            </div>
        </div>
        <div class="story-name">Your Story 🌈</div>
    </div>
    
 <?php 
    if($stories && mysqli_num_rows($stories) > 0) {
        while($story = mysqli_fetch_assoc($stories)) { 
            // Profile picture check
            $avatar_path = "uploads/" . ($story['avatar'] ?? '');
            if(!empty($story['avatar']) && file_exists($avatar_path)) {
                $thumb = '<img src="'.$avatar_path.'" style="width:100%;height:100%;object-fit:cover;">';
            } else {
                // Agar profile picture nahi hai toh name ka first letter
                $thumb = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#F9A825,#F57F17);color:white;font-size:24px;font-weight:bold;">' . strtoupper(substr($story['name'], 0, 1)) . '</div>';
            }
    ?>
    <div class="story-item" onclick="openStoryModal('uploads/<?= $story['image'] ?>', '<?= htmlspecialchars($story['name']) ?>', '<?= addslashes($story['caption'] ?? '') ?>', <?= $story['id'] ?>, <?= $story['user_id'] ?>)">
        <div class="story-circle">
            <div class="story-inner">
                <?= $thumb ?>
            </div>
        </div>
        <div class="story-name"><?= substr(htmlspecialchars($story['name']), 0, 10) ?></div>
    </div>
    <?php } } else { ?>
        <div style="padding: 15px; color: #999;">No stories from friends yet 🌻</div>
    <?php } ?>
</div>
<?php 
// Debug - Check if avatar exists
$test_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, name, avatar FROM users WHERE id != $user_id LIMIT 1"));
echo "<!-- Debug: Avatar for user: " . $test_user['avatar'] . " -->";
?>
    <!-- Posts Feed -->
    <?php
    $posts = mysqli_query($conn, "SELECT p.*, u.name, u.avatar FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
    if(mysqli_num_rows($posts) > 0) {
        while($post = mysqli_fetch_assoc($posts)) {
            $like_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM likes WHERE post_id={$post['id']}"));
            $is_liked = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM likes WHERE post_id={$post['id']} AND user_id=$user_id"));
            $comments = mysqli_query($conn, "SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id={$post['id']} ORDER BY c.created_at DESC LIMIT 5");
    ?>
    <div class="post-card">
        <div class="post-header">
            <?php if($post['avatar'] && file_exists("uploads/".$post['avatar'])) { ?>
                <img src="uploads/<?= $post['avatar'] ?>" class="avatar">
            <?php } else { ?>
                <div class="avatar-text"><?= strtoupper(substr($post['name'], 0, 1)) ?></div>
            <?php } ?>
            <strong><?= htmlspecialchars($post['name']) ?></strong>
        </div>
        <img src="uploads/<?= $post['image'] ?>" class="post-image" onerror="this.src='https://via.placeholder.com/400'">
       <div class="post-actions">
    <a href="like_post.php?post_id=<?= $post['id'] ?>" class="action-btn"><?= $is_liked ? '💗' : '💖' ?></a>
    <button class="action-btn" onclick="focusComment(<?= $post['id'] ?>)">🗨️</button>
    <button class="action-btn" onclick="sharePost()">🔄</button>
</div>
        <div class="likes-count">❤️ <?= $like_count ?> likes</div>
        <div class="post-caption"><strong><?= htmlspecialchars($post['name']) ?></strong> <?= htmlspecialchars($post['caption']) ?></div>
        <div class="comments-section" id="comments-<?= $post['id'] ?>">
            <?php while($comment = mysqli_fetch_assoc($comments)) { ?>
                <div class="comment"><strong><?= htmlspecialchars($comment['name']) ?></strong> <?= htmlspecialchars($comment['comment']) ?></div>
            <?php } ?>
            <form method="POST" action="post_comment.php" class="mt-2">
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <div class="input-group">
                    <input type="text" name="comment" class="form-control form-control-sm" placeholder="Write a comment..." required>
                    <button class="btn-sunflower" style="padding: 6px 16px; font-size:13px;">Post</button>
                </div>
                 <!-- Edit & Delete Buttons-->
<?php if($post['user_id'] == $user_id): ?>
    <a href="edit_post.php?id=<?= $post['id'] ?>" class="action-btn" style="color: #F57F17; font-size: 18px;">✏️</a>
    <button class="action-btn" onclick="deletePost(<?= $post['id'] ?>)" style="color: #dc3545; font-size: 18px; background: none; border: none;">🗑️</button>
<?php endif; ?>
</div>
            </form>
        </div>
    </div>
    <?php } } else { ?>
        <div class="text-center py-5">
            <p>No posts yet. <a href="create_post.php">Create your first post</a></p>
        </div>
    <?php } ?>
</div>

<!-- Story Modal -->
<div id="storyModal" class="story-modal">
    <button class="close-story" onclick="closeStoryModal()">✕</button>
    <button id="editStoryBtn" class="edit-story-btn" onclick="editStory()">✏️ Edit Story</button>
    <img id="storyImg" class="story-img">
    <div id="storyCaption" class="story-caption"></div>
    <div class="comments-panel">
        <div id="storyComments" class="comment-text">Loading comments...</div>
        <div class="comment-input-area">
            <input type="text" id="storyCommentInput" class="comment-input" placeholder="Write a comment...">
            <button onclick="addStoryComment()" class="comment-send-btn">Send</button>
        </div>
    </div>
</div>
<script>
let currentStoryId = null;
let currentStoryUserId = null;

function openStoryModal(imageUrl, userName, caption, storyId, storyUserId) {
    document.getElementById('storyImg').src = imageUrl;
    document.getElementById('storyImg').style.display = 'block';
    document.getElementById('storyCaption').innerHTML = caption ? caption : '';
    document.getElementById('storyModal').style.display = 'flex';
    currentStoryId = storyId;
    currentStoryUserId = storyUserId;
    
    // Edit button show/hide (sirf apni story ke liye)
    const loggedInUserId = <?= $user_id ?>;
    const editBtn = document.getElementById('editStoryBtn');
    if(editBtn) {
        editBtn.style.display = (storyUserId == loggedInUserId) ? 'block' : 'none';
    }
    
    loadStoryComments(storyId);
}

// Apni story open karne ka function
function openMyStory() {
    <?php 
    $check = mysqli_query($conn, "SELECT * FROM stories WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 1");
    $my = mysqli_fetch_assoc($check);
    if($my && file_exists("uploads/".$my['image'])) { 
    ?>
        openStoryModal('uploads/<?= $my['image'] ?>', 'You', '<?= addslashes($my['caption'] ?? '') ?>', <?= $my['id'] ?>, <?= $user_id ?>);
    <?php } else { ?>
        location.href = 'create_story.php';
    <?php } ?>
}

function closeStoryModal() {
    document.getElementById('storyModal').style.display = 'none';
    currentStoryId = null;
}

function loadStoryComments(storyId) {
    fetch(`get_story_comments.php?story_id=${storyId}`)
        .then(response => response.json())
        .then(data => {
            const commentsDiv = document.getElementById('storyComments');
            if(data.length > 0) {
                commentsDiv.innerHTML = data.map(c => `<div><strong>${c.name}</strong> ${c.comment} <small style="color:#aaa;">${c.time}</small></div>`).join('');
            } else {
                commentsDiv.innerHTML = 'No comments yet. Be the first! ✨';
            }
        })
        .catch(() => {
            document.getElementById('storyComments').innerHTML = 'No comments yet. Be the first! ✨';
        });
}

function addStoryComment() {
    const comment = document.getElementById('storyCommentInput').value;
    if(comment.trim() === '') return;
    
    fetch('add_story_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `story_id=${currentStoryId}&comment=${encodeURIComponent(comment)}`
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            document.getElementById('storyCommentInput').value = '';
            loadStoryComments(currentStoryId);
        }
    });
}

function editStory() {
    if(currentStoryId) window.location.href = `edit_story.php?story_id=${currentStoryId}`;
}

function focusComment(postId) {
    document.querySelector(`#comments-${postId} input`).focus();
}

function sharePost() {
    if(navigator.share) {
        navigator.share({ title: 'Sunflora', text: 'Check out this post!' });
    } else {
        alert('Share link copied!');
    }
}

document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') closeStoryModal();
});
function deletePost(postId) {
    if(confirm('Are you sure you want to delete this post? This action cannot be undone!')) {
        window.location.href = 'delete_post.php?id=' + postId;
    }
}

</script>
<!-- Story Modal -->
<div id="storyModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 9999; align-items: center; justify-content: center;">
    <button onclick="closeStoryModal()" style="position: absolute; top: 20px; right: 20px; background: white; border: none; width: 40px; height: 40px; border-radius: 50%; font-size: 20px; cursor: pointer;">✕</button>
    <img id="storyImg" style="max-width: 90%; max-height: 70vh; border-radius: 20px;">
    <div id="storyCaption" style="position: absolute; bottom: 120px; color: white; text-align: center; width: 100%;"></div>
</div>
</body>
</html>