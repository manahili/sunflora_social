<?php include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");
$q = $_GET['q'] ?? '';
$results = mysqli_query($conn, "SELECT * FROM users WHERE name LIKE '%$q%' AND id != $user_id LIMIT 20");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="<?= (isset($current_user['dark_mode']) && $current_user['dark_mode'] == 1) ? 'dark-mode' : '' ?>"style="background: linear-gradient(135deg, #FFF3E0, #FFE0B2);">
<nav class="navbar" style="background: linear-gradient(135deg, #F9A825, #F57F17); padding: 12px 0;">
    <div class="container d-flex justify-content-between">
        <a href="index.php" class="logo" style="color:white; text-decoration:none;">🌻 Sunflora</a>
        <a href="index.php" style="color:white; background:rgba(255,255,255,0.2); padding:8px 20px; border-radius:50px; text-decoration:none;">Back</a>
    </div>
</nav>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3>Results for "<?= htmlspecialchars($q) ?>"</h3>
            <?php while($user = mysqli_fetch_assoc($results)) { ?>
                <div class="card mb-2 p-3 d-flex flex-row justify-content-between align-items-center">
                    <div><strong><?= htmlspecialchars($user['name']) ?></strong><br><small><?= htmlspecialchars($user['city']) ?></small></div>
                    <a href="profile.php?id=<?= $user['id'] ?>" class="btn btn-sm" style="background: #F57F17; color:white;">View</a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>