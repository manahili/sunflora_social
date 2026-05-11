<?php include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$other_id = $_GET['user_id'];
$other = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$other_id"));

// Mark messages as read
mysqli_query($conn, "UPDATE messages SET is_read=1 WHERE sender_id=$other_id AND receiver_id=$user_id");

if(isset($_POST['send'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO messages (sender_id, receiver_id, message) VALUES ($user_id, $other_id, '$msg')");
    header("Location: send_message.php?user_id=$other_id");
    exit();
}

$messages = mysqli_query($conn, "SELECT * FROM messages WHERE (sender_id=$user_id AND receiver_id=$other_id) OR (sender_id=$other_id AND receiver_id=$user_id) ORDER BY created_at ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Chat with <?= htmlspecialchars($other['name']) ?> - Sunflora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .chat-container { height: 500px; overflow-y: auto; display: flex; flex-direction: column; padding: 15px; }
        .msg-sent { background: linear-gradient(135deg, #F9A825, #F57F17); color: white; align-self: flex-end; border-radius: 20px 20px 5px 20px; }
        .msg-received { background: #f0f0f0; color: #333; align-self: flex-start; border-radius: 20px 20px 20px 5px; }
        .message { max-width: 70%; padding: 10px 15px; margin: 8px; }
        .chat-input { position: sticky; bottom: 0; background: white; padding: 10px; border-top: 1px solid #ddd; }
    </style>
</head>
<body class="<?= (isset($current_user['dark_mode']) && $current_user['dark_mode'] == 1) ? 'dark-mode' : '' ?>">

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="messages.php" class="back-btn">Back</a>
        
        <!-- User Info with DP -->
        <div class="d-flex align-items-center gap-2">
            <?php 
            $avatar_path = "uploads/" . ($other['avatar'] ?? 'default.png');
            if(!empty($other['avatar']) && file_exists($avatar_path)) { 
            ?>
                <img src="<?= $avatar_path ?>" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white;">
            <?php } else { ?>
                <div style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; font-weight: bold;">
                    <?= strtoupper(substr($other['name'], 0, 1)) ?>
                </div>
            <?php } ?>
            <strong style="color: white;"><?= htmlspecialchars($other['name']) ?></strong>
        </div>
        
        <div style="width: 70px;"></div>
    </div>
</nav>

<div class="container mt-3">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="chat-container" id="chatContainer">
            <?php while($msg = mysqli_fetch_assoc($messages)) { ?>
                <div class="message <?= $msg['sender_id'] == $user_id ? 'msg-sent' : 'msg-received' ?>">
                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                    <div class="small <?= $msg['sender_id'] == $user_id ? 'text-white-50' : 'text-muted' ?>" style="font-size: 10px;">
                        <?= date("h:i A", strtotime($msg['created_at'])) ?>
                    </div>
                </div>
            <?php } ?>
        </div>
        
        <form method="POST" class="chat-input">
            <div class="input-group">
                <input type="text" name="message" class="form-control" placeholder="Type a message..." required autocomplete="off" style="border-radius: 50px 0 0 50px;">
                <button type="submit" name="send" class="btn-sunflower" style="border-radius: 0 50px 50px 0;">Send</button>
            </div>
        </form>
    </div>
</div>

<script>
// Auto scroll to bottom
const container = document.getElementById('chatContainer');
container.scrollTop = container.scrollHeight;
</script>

</body>
</html>