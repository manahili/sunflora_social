<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Check if post belongs to current user
$check = mysqli_query($conn, "SELECT * FROM posts WHERE id = $post_id AND user_id = $user_id");
if(mysqli_num_rows($check) == 0) {
    header("Location: index.php");
    exit();
}

$post = mysqli_fetch_assoc($check);
$error = '';
$success = '';

// Update post
if(isset($_POST['update_post'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    
    // Check if new image uploaded
    if(isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
        $file_type = strtolower(pathinfo($_FILES['new_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(in_array($file_type, $allowed)) {
            // Delete old image
            $old_image_path = "uploads/" . $post['image'];
            if(file_exists($old_image_path)) {
                unlink($old_image_path);
            }
            
            // Upload new image
            $new_filename = time() . '_' . rand(1000, 9999) . '.' . $file_type;
            $target_file = "uploads/" . $new_filename;
            
            if(move_uploaded_file($_FILES['new_image']['tmp_name'], $target_file)) {
                $query = "UPDATE posts SET title = '$title', caption = '$caption', image = '$new_filename' WHERE id = $post_id";
                mysqli_query($conn, $query);
                $success = "Post updated successfully!";
                header("refresh:2;url=index.php");
                exit();
            } else {
                $error = "Failed to upload new image!";
            }
        } else {
            $error = "Only JPG, PNG, GIF files allowed!";
        }
    } else {
        // Update without image change
        $query = "UPDATE posts SET title = '$title', caption = '$caption' WHERE id = $post_id";
        mysqli_query($conn, $query);
        $success = "Post updated successfully!";
        header("refresh:2;url=index.php");
        exit();
    }
}

// Delete post
if(isset($_POST['delete_post'])) {
    $image_path = "uploads/" . $post['image'];
    if(file_exists($image_path)) {
        unlink($image_path);
    }
    mysqli_query($conn, "DELETE FROM posts WHERE id = $post_id");
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post - Sunflora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .preview-img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 15px;
            margin-top: 10px;
        }
        .current-img {
            border-radius: 15px;
            max-height: 200px;
            width: auto;
        }
    </style>
</head>
<body class="<?= isset($_COOKIE['dark_mode']) ? 'dark-mode' : '' ?>">

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="index.php" class="logo">🌻 Sunflora</a>
        <a href="index.php" class="back-btn">Back</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 p-4">
                <h2 class="text-center mb-4">✏️ Edit Post</h2>
                
                <?php if($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                
                <!-- Current Image -->
                <div class="text-center mb-3">
                    <label class="form-label fw-bold">Current Image:</label>
                    <div>
                        <img src="uploads/<?= $post['image'] ?>" class="current-img" style="max-width: 100%; max-height: 200px;">
                    </div>
                </div>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($post['title'] ?? '') ?>" placeholder="Enter post title...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Caption</label>
                        <textarea name="caption" class="form-control" rows="4" placeholder="Write your caption..."><?= htmlspecialchars($post['caption']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Change Image (Optional)</label>
                        <input type="file" name="new_image" class="form-control" accept="image/*" id="newImage">
                        <div id="imagePreview" class="mt-2"></div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="update_post" class="btn-sunflower flex-grow-1">
                            <i class="ri-save-line"></i> Update Post
                        </button>
                        <button type="submit" name="delete_post" class="btn btn-danger flex-grow-1" onclick="return confirm('Are you sure you want to delete this post? This action cannot be undone!')">
                            <i class="ri-delete-bin-line"></i> Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('newImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const previewDiv = document.getElementById('imagePreview');
    if(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewDiv.innerHTML = `<img src="${e.target.result}" class="preview-img" alt="Preview">`;
        };
        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>