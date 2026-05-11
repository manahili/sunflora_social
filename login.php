<?php 
include 'config.php';
if(isset($_SESSION['user_id'])) header("Location: index.php");

$dark_mode = isset($_COOKIE['dark_mode']) ? 1 : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Sunflora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: linear-gradient(135deg, #FFF3E0, #FFE0B2); min-height: 100vh; font-family: 'Poppins', sans-serif; }
        .card { border-radius: 30px; border: none; }
        .btn-sunflower { background: linear-gradient(135deg, #F9A825, #F57F17); color: white; border: none; padding: 12px; border-radius: 50px; font-weight: 600; width: 100%; }
        .dark-mode-toggle { position: fixed; top: 20px; right: 20px; background: rgba(0,0,0,0.1); padding: 10px 15px; border-radius: 50px; text-decoration: none; color: #333; }
        body.dark-mode .dark-mode-toggle { background: rgba(255,255,255,0.2); color: white; }
    </style>
</head>
<body class="<?= $dark_mode ? 'dark-mode' : '' ?>">

<a href="dark_mode_toggle.php" class="dark-mode-toggle"><?= $dark_mode ? '☀️' : '🌙' ?></a>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg p-5">
                <h1 class="text-center mb-4">🌻 Sunflora</h1>
                <form method="POST">
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                    <button type="submit" name="login" class="btn-sunflower">Login</button>
                </form>
                <p class="text-center mt-3">No account? <a href="register.php">Register</a></p>
            </div>
        </div>
    </div>
</div>
<?php
if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
    } else {
        echo "<script>alert('Invalid credentials!')</script>";
    }
}
?>
</body>
</html>