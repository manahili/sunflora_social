<?php include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$conversations = mysqli_query($conn, "SELECT DISTINCT 
    CASE WHEN sender_id=$user_id THEN receiver_id ELSE sender_id END as other_id 
    FROM messages WHERE sender_id=$user_id OR receiver_id=$user_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Messages - Sunflora</title>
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
            <h3 class="mb-3"><i class="ri-chat-heart-line"></i> Messages</h3>
            
            <?php if(mysqli_num_rows($conversations) > 0) {
                while($conv = mysqli_fetch_assoc($conversations)) {
                    $other = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id={$conv['other_id']}"));
                    $last_msg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM messages WHERE (sender_id={$conv['other_id']} AND receiver_id=$user_id) OR (sender_id=$user_id AND receiver_id={$conv['other_id']}) ORDER BY created_at DESC LIMIT 1"));
                    $unread = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM messages WHERE sender_id={$conv['other_id']} AND receiver_id=$user_id AND is_read=0"));
            ?>
            <div class="card mb-2 p-3" style="cursor:pointer; border-radius: 20px;" onclick="location.href='send_message.php?user_id=<?= $conv['other_id'] ?>'">
                <div class="d-flex align-items-center gap-3">
                    <!-- DP / Avatar -->
                    <?php 
                    $avatar_path = "uploads/" . ($other['avatar'] ?? 'default.png');
                    if(!empty($other['avatar']) && file_exists($avatar_path)) { 
                    ?>
                        <img src="<?= $avatar_path ?>" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 2px solid #F9A825;">
                    <?php } else { ?>
                        <div style="width: 55px; height: 55px; border-radius: 50%; background: linear-gradient(135deg, #F9A825, #F57F17); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: bold;">
                            <?= strtoupper(substr($other['name'], 0, 1)) ?>
                        </div>
                    <?php } ?>
                    
                    <div class="flex-grow-1">
                        <strong><?= htmlspecialchars($other['name']) ?></strong>
                        <?php if($unread > 0) { ?>
                            <span class="badge" style="background: #F57F17; margin-left: 8px;"><?= $unread ?></span>
                        <?php } ?>
                        <div class="small text-muted">
                            <?= strlen($last_msg['message']) > 40 ? substr($last_msg['message'], 0, 40) . '...' : $last_msg['message'] ?>
                        </div>
                    </div>
                    
                    <i class="ri-chat-3-line" style="font-size: 24px; color: #F57F17;"></i>
                </div>
            </div>
            <?php } } else { ?>
                <div class="text-center py-5">
                    <i class="ri-mail-open-line" style="font-size: 64px; color: #ccc;"></i>
                    <p class="mt-3">No messages yet. Start a conversation!</p>
                    <a href="search.php" class="btn-sunflower">Find Friends</a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>