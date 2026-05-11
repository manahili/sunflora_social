<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Dark mode variable set karo
$dark_mode = isset($_COOKIE['dark_mode']) ? 1 : 0;

if(isset($_POST['post_story'])) {
    if(isset($_FILES['story_file']) && $_FILES['story_file']['error'] == 0) {
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_name = $_FILES['story_file']['name'];
        $file_tmp = $_FILES['story_file']['tmp_name'];
        $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $allowed_videos = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
        $allowed_all = array_merge($allowed_images, $allowed_videos);
        
        if(in_array($file_type, $allowed_all)) {
            $new_filename = time() . '_' . rand(1000, 9999) . '.' . $file_type;
            $target_file = $target_dir . $new_filename;
            
            if(move_uploaded_file($file_tmp, $target_file)) {
                $media_type = in_array($file_type, $allowed_videos) ? 'video' : 'image';
                $caption = mysqli_real_escape_string($conn, $_POST['caption'] ?? '');
                mysqli_query($conn, "INSERT INTO stories (user_id, image, file_type, caption) VALUES ($user_id, '$new_filename', '$media_type', '$caption')");
                $success = "Story uploaded successfully! 🎉";
                header("refresh:2;url=index.php");
                exit();
            } else {
                $error = "Failed to upload file!";
            }
        } else {
            $error = "Only JPG, PNG, GIF, MP4, MOV files are allowed!";
        }
    } else {
        $error = "Please select an image or video!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Story - Sunflora</title>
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
        
        body.dark-mode {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }
        
        body.dark-mode .card {
            background: #16213e;
            color: white;
        }
        
        body.dark-mode .form-control {
            background: #0f3460;
            border-color: #e94560;
            color: white;
        }
        
        body.dark-mode .preview-box {
            background: #0f3460;
            border-color: #e94560;
        }
        
        body.dark-mode .text-muted {
            color: #aaa !important;
        }
        
        .navbar {
            background: linear-gradient(135deg, #F9A825, #F57F17);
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
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .btn-sunflower {
            background: linear-gradient(135deg, #F9A825, #F57F17);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            width: 100%;
        }
        
        .btn-sunflower:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(245,127,23,0.3);
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
            color: white;
        }
        
        .preview-box {
            border: 2px dashed #F9A825;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            background: #FFF8F0;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .preview-box:hover {
            border-color: #F57F17;
            background: #FFF3E0;
        }
        
        .preview-container {
            margin-top: 15px;
            text-align: center;
            display: none;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 250px;
            border-radius: 20px;
        }
        
        .preview-video {
            max-width: 100%;
            max-height: 250px;
            border-radius: 20px;
        }
        
        h2 {
            background: linear-gradient(135deg, #F9A825, #F57F17);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }
        
        .file-input {
            display: none;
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

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 p-md-5">
                <h2 class="text-center mb-4">
                    <i class="ri-add-circle-line" style="color: #F57F17;"></i> Add to Your Story
                </h2>
                
                <?php if($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" id="storyForm">
                    <div class="preview-box" onclick="document.getElementById('storyFile').click()">
                        <i class="ri-image-line" style="font-size: 48px; color: #F9A825;"></i>
                        <i class="ri-video-line" style="font-size: 48px; color: #F9A825;"></i>
                        <p class="mt-2 text-muted">Click to select image or video</p>
                        <p class="small text-muted">JPG, PNG, GIF, MP4, MOV (Max 50MB)</p>
                    </div>
                    
                    <input type="file" name="story_file" id="storyFile" class="file-input" accept="image/*,video/*" required>
                    
                    <div id="previewContainer" class="preview-container">
                        <div id="imagePreview"></div>
                        <div id="videoPreview"></div>
                    </div>
                    
                    <div class="mt-3">
                        <textarea name="caption" class="form-control" rows="2" placeholder="Add a caption... (Optional)" style="border-radius: 20px;"></textarea>
                    </div>
                    
                    <!-- FIXED BUTTON -->
                    <button type="submit" name="post_story" class="btn-sunflower mt-3">
                        <i class="ri-send-plane-line"></i> Share Story
                    </button>
                    
                    <!-- CANCEL BUTTON -->
                    <a href="index.php" class="btn-cancel mt-2">
                        <i class="ri-close-line"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('storyFile').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const videoPreview = document.getElementById('videoPreview');
    
    imagePreview.innerHTML = '';
    videoPreview.innerHTML = '';
    
    if(file) {
        const fileType = file.type;
        const url = URL.createObjectURL(file);
        
        if(fileType.startsWith('image/')) {
            imagePreview.innerHTML = `<img src="${url}" class="preview-image" alt="Preview">`;
            videoPreview.innerHTML = '';
            previewContainer.style.display = 'block';
        } else if(fileType.startsWith('video/')) {
            videoPreview.innerHTML = `<video src="${url}" class="preview-video" controls autoplay muted></video>`;
            imagePreview.innerHTML = '';
            previewContainer.style.display = 'block';
        }
    } else {
        previewContainer.style.display = 'none';
    }
});
</script>

</body>
</html>