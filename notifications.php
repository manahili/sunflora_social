<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$dark_mode = isset($_COOKIE['dark_mode']) ? 1 : 0;
mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE user_id=$user_id");
$notifications = mysqli_query($conn, "SELECT * FROM notifications WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notifications - Sunflora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $dark_mode ? 'dark-mode' : '' ?>">

<nav class="navbar">
    <div class="container d-flex justify-content-between">
        <a href="index.php" class="logo">🌻 Sunflora</a>
        <a href="index.php" class="back-btn">Back</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3>🔔 Notifications</h3>
            <?php while($n = mysqli_fetch_assoc($notifications)) { ?>
                <div class="card mb-2 p-3"><?= htmlspecialchars($n['message']) ?></div>
            <?php } ?>
        </div>
    </div>
</div>

<a href="dark_mode_toggle.php" style="position: fixed; bottom: 20px; right: 20px; background: #F57F17; color: white; padding: 10px 15px; border-radius: 50px; text-decoration: none;"><?= $dark_mode ? '☀️' : '🌙' ?></a>
</body>
</html>