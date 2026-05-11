<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2><i class="ri-edit-line"></i> Edit User</h2>

    <?php
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
    $user = mysqli_fetch_assoc($result);
    ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" value="<?= $user['age'] ?>" required>
        </div>
        <div class="mb-3">
            <label>City</label>
            <input type="text" name="city" class="form-control" value="<?= $user['city'] ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-custom">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>

    <?php
    if(isset($_POST['update'])) {
        $id = $_POST['id'];
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $age = (int)$_POST['age'];
        $city = mysqli_real_escape_string($conn, $_POST['city']);

        $update = "UPDATE users SET name='$name', age=$age, city='$city' WHERE id=$id";
        if(mysqli_query($conn, $update)) {
            echo "<div class='alert alert-success mt-3'>Updated! Redirecting...</div>";
            header("refresh:2;url=index.php");
        }
    }
    ?>
</div>
</body>
</html>

