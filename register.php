<?php 
include 'config.php';
if(isset($_SESSION['user_id'])) header("Location: index.php");

$dark_mode = isset($_COOKIE['dark_mode']) ? 1 : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Sunflora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $dark_mode ? 'dark-mode' : '' ?>">

<a href="dark_mode_toggle.php" style="position: fixed; top: 20px; right: 20px; background: rgba(0,0,0,0.1); padding: 10px 15px; border-radius: 50px; text-decoration: none;"><?= $dark_mode ? '☀️' : '🌙' ?></a>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg p-5">
                <h1 class="text-center mb-4">🌻 Sunflora</h1>
                <form method="POST">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                    <input type="text" name="city" class="form-control mb-3" placeholder="City">
                    <textarea name="bio" rows="3" class="form-control mb-3" placeholder="Bio"></textarea>
                    <button type="submit" name="register" class="btn-sunflower">Register</button>
                </form>
                <p class="text-center mt-3">Already have account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>
</div>
<?php
if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already exists!')</script>";
    } else {
        mysqli_query($conn, "INSERT INTO users (name, email, password, city, bio) VALUES ('$name', '$email', '$password', '$city', '$bio')");
        header("Location: login.php");
    }
}
?>
</body>
</html>