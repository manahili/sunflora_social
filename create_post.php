<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

if(isset($_POST['post'])) {
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_name = $_FILES['image']['name'];
        $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(in_array($file_type, $allowed)) {
            $new_filename = time() . '_' . rand(1000, 9999) . '.' . $file_type;
            $target_file = $target_dir . $new_filename;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $query = "INSERT INTO posts (user_id, image, caption) VALUES ($user_id, '$new_filename', '$caption')";
                if(mysqli_query($conn, $query)) {
                    $success = "✅ Post uploaded successfully!";
                    // Clear form - No redirect!
                } else {
                    $error = "Database error: " . mysqli_error($conn);
                }
            } else {
                $error = "Failed to upload image!";
            }
        } else {
            $error = "Only JPG, PNG, GIF files are allowed!";
        }
    } else {
        $error = "Please select an image!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Post - Sunflora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .preview-box {
            border: 2px dashed #F9A825;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            background: #FFF8F0;
        }
        .preview-box:hover {
            border-color: #F57F17;
            background: #FFF3E0;
        }
        .preview-img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 15px;
            margin-top: 15px;
        }
    </style>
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
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4" style="color: #F57F17;">✨ Create New Post</h2>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <?php if($success): ?>
                        <div class="alert alert-success"><?= $success ?> <a href="create_post.php">Post Another?</a></div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data" id="postForm">
                        <div class="preview-box" id="previewBox" onclick="document.getElementById('imageInput').click()">
                            <i class="ri-image-line" style="font-size: 48px; color: #F9A825;"></i>
                            <p class="mt-2 text-muted">Click to select image</p>
                            <input type="file" name="image" id="imageInput" class="d-none" accept="image/*" required>
                            <div id="imagePreview" class="mt-2"></div>
                        </div>
                        
                        <div class="mt-3">
                            <textarea name="caption" class="form-control" rows="3" placeholder="Write a caption... (Optional)" style="border-radius: 15px;"></textarea>
                        </div>
                        
                        <button type="submit" name="post" class="btn-sunflower w-100 mt-3">
                            <i class="ri-send-plane-line"></i> Share Post
                        </button>
                        
                        <a href="index.php" class="btn btn-outline-secondary w-100 mt-2" style="border-radius: 50px;">
                            View My Posts
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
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

// Clear form after success (optional)
<?php if($success): ?>
    document.getElementById('postForm').reset();
    document.getElementById('imagePreview').innerHTML = '';
<?php endif; ?>
</script>

</body>
</html>