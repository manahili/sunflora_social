<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$story_id = isset($_GET['story_id']) ? (int)$_GET['story_id'] : 0;
$check = mysqli_query($conn, "SELECT * FROM stories WHERE id = $story_id AND user_id = $user_id");
if(mysqli_num_rows($check) == 0) {
    header("Location: index.php");
    exit();
}
$story = mysqli_fetch_assoc($check);

// Update caption
if(isset($_POST['update_caption'])) {
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    mysqli_query($conn, "UPDATE stories SET caption = '$caption' WHERE id = $story_id");
    header("Location: index.php");
    exit();
}

// Delete story
if(isset($_POST['delete_story'])) {
    $image_path = "uploads/" . $story['image'];
    if(file_exists($image_path)) unlink($image_path);
    mysqli_query($conn, "DELETE FROM stories WHERE id = $story_id");
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Story - Sunflora</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
            min-height: 100vh;
        }
        
        /* Navbar - Sunflower Theme */
        .navbar {
            background: linear-gradient(135deg, #F9A825, #F57F17);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 12px 0;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }
        
        .back-btn {
            color: white;
            font-size: 20px;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 50px;
            transition: 0.3s;
        }
        
        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        
        /* Card - Sunflower Theme */
        .card {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 30px;
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .card-title {
            background: linear-gradient(135deg, #F9A825, #F57F17);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }
        
        /* Media Preview */
        .media-preview {
            background: #FFF8F0;
            border-radius: 20px;
            padding: 15px;
            text-align: center;
            border: 1px solid #F9A825;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 300px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .preview-video {
            max-width: 100%;
            max-height: 300px;
            border-radius: 20px;
        }
        
        /* Form Elements */
        .form-label {
            color: #E65100;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-control {
            border: 1px solid #F9A825;
            border-radius: 20px;
            padding: 12px 15px;
            transition: 0.3s;
        }
        
        .form-control:focus {
            border-color: #F57F17;
            box-shadow: 0 0 0 3px rgba(245,127,23,0.2);
            outline: none;
        }
        
        /* Buttons - Sunflower Theme */
        .btn-update {
            background: linear-gradient(135deg, #F9A825, #F57F17);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            width: 100%;
        }
        
        .btn-update:hover {
            transform: scale(1.02);
            color: white;
            box-shadow: 0 5px 15px rgba(245,127,23,0.3);
        }
        
        .btn-delete {
            background: transparent;
            color: #dc3545;
            border: 2px solid #dc3545;
            padding: 10px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            width: 100%;
        }
        
        .btn-delete:hover {
            background: #dc3545;
            color: white;
            transform: scale(1.02);
        }
        
        .btn-cancel {
            background: transparent;
            color: #666;
            border: 2px solid #ddd;
            padding: 10px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-cancel:hover {
            background: #eee;
            color: #333;
        }
        
        hr {
            border-color: #F9A825;
            opacity: 0.3;
        }
        
        /* Warning text */
        .warning-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 10px;
        }
        
        @media (max-width: 768px) {
            .container { padding: 0 15px; }
            .card { margin: 0 10px; }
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
            <div class="card p-4 p-md-5">
                <h2 class="card-title text-center mb-4">
                    <i class="ri-edit-line" style="color: #F57F17;"></i> Edit Your Story
                </h2>
                
                <!-- Media Preview -->
                <div class="media-preview mb-4">
                    <?php if($story['file_type'] == 'video') { ?>
                        <video src="uploads/<?= $story['image'] ?>" class="preview-video" controls></video>
                        <p class="text-muted mt-2 small"><i class="ri-video-line"></i> Video Story</p>
                    <?php } else { ?>
                        <img src="uploads/<?= $story['image'] ?>" class="preview-image" alt="Story Image">
                        <p class="text-muted mt-2 small"><i class="ri-image-line"></i> Image Story</p>
                    <?php } ?>
                </div>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label"><i class="ri-quote-text-line"></i> Caption</label>
                        <textarea name="caption" class="form-control" rows="3" placeholder="Write something..."><?= htmlspecialchars($story['caption'] ?? '') ?></textarea>
                    </div>
                    
                    <button type="submit" name="update_caption" class="btn-update mb-2">
                        <i class="ri-save-line"></i> Update Story
                    </button>
                    
                    <button type="submit" name="delete_story" class="btn-delete mb-2" onclick="return confirm('⚠️ Are you sure you want to delete this story? This action cannot be undone.')">
                        <i class="ri-delete-bin-line"></i> Delete Story
                    </button>
                    
                    <a href="index.php" class="btn-cancel">
                        <i class="ri-close-line"></i> Cancel
                    </a>
                    
                    <p class="warning-text text-center mt-3">
                        <i class="ri-error-warning-line"></i> Story will disappear after 24 hours
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>