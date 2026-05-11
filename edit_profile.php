<?php include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

if(isset($_POST['update'])) {
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    if($_FILES['avatar']['name']) {
        $avatar = time()."_".$_FILES['avatar']['name'];
        move_uploaded_file($_FILES['avatar']['tmp_name'], "uploads/".$avatar);
        mysqli_query($conn, "UPDATE users SET bio='$bio', city='$city', avatar='$avatar' WHERE id=$user_id");
    } else {
        mysqli_query($conn, "UPDATE users SET bio='$bio', city='$city' WHERE id=$user_id");
    }
    header("Location: profile.php?id=$user_id");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="<?= (isset($current_user['dark_mode']) && $current_user['dark_mode'] == 1) ? 'dark-mode' : '' ?>" style="background: linear-gradient(135deg, #FFF3E0, #FFE0B2);">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4 p-4">
                <h2 class="text-center mb-4">Edit Profile</h2>
                <form method="POST" enctype="multipart/form-data">
                    <textarea name="bio" class="form-control mb-3" rows="4" placeholder="Bio"><?= htmlspecialchars($current_user['bio']) ?></textarea>
                    <input type="text" name="city" class="form-control mb-3" placeholder="City" value="<?= htmlspecialchars($current_user['city']) ?>">
                    <input type="file" name="avatar" class="form-control mb-3" accept="image/*">
                    <button type="submit" name="update" class="btn w-100 text-white" style="background: linear-gradient(135deg, #F9A825, #F57F17);">Save</button>
                    <a href="profile.php?id=<?= $user_id ?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>