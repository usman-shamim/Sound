<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

$video_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$success = '';

// Get current video data
$query = "SELECT * FROM videos WHERE video_id = $video_id LIMIT 1";
$result = mysqli_query($conn, $query);

if(!$result || mysqli_num_rows($result) == 0) {
    header('Location: manage_video.php');
    exit;
}

$video = mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $artist = mysqli_real_escape_string($conn, $_POST['artist']);
    $album = mysqli_real_escape_string($conn, $_POST['album']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $language = mysqli_real_escape_string($conn, $_POST['language']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $file_path = mysqli_real_escape_string($conn, $_POST['video_link']);

    $image_filename = $video['image_path'];

    // Handle image upload
    if(isset($_FILES['image_path']) && $_FILES['image_path']['error'] == 0) {
        $image_file = $_FILES['image_path'];
        $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if(!in_array($image_file['type'], $allowed_image_types)) {
            $error = "Thumbnail must be JPG, PNG, GIF, or WebP!";
        } elseif($image_file['size'] > 5 * 1024 * 1024) {
            $error = "Thumbnail size must be less than 5MB!";
        } else {
            $old_image_path = '../uploads/thumbnails/' . $video['image_path'];
            $image_filename = 'thumb_' . time() . '_' . basename($image_file['name']);
            $image_path = '../uploads/thumbnails/' . $image_filename;

            if(move_uploaded_file($image_file['tmp_name'], $image_path)) {
                if(file_exists($old_image_path)) unlink($old_image_path);
            } else {
                $error = "Failed to upload thumbnail!";
            }
        }
    }

    if(empty($error)) {
        $update_query = "UPDATE videos SET title='$title', artist='$artist', album='$album', genre='$genre', language='$language', year='$year', image_path='$image_filename', file_path='$file_path', description='$description' WHERE video_id = $video_id";
        
        if(mysqli_query($conn, $update_query)) {
            header('Location: manage_video.php?msg=updated');
            exit;
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Video - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --primary-light: #a78bfa;
            --secondary: #ec4899;
        }
        
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #e2e8f0;
            min-height: 100vh;
        }
        
        .container {
            max-width: 700px;
            padding: 2rem;
        }
        
        .form-card {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(124, 58, 237, 0.15);
            border-radius: 1rem;
            padding: 2rem;
            backdrop-filter: blur(10px);
        }
        
        .form-title {
            color: #a78bfa;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        .form-label {
            color: #cbd5e1;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(124, 58, 237, 0.2);
            color: #e2e8f0;
            padding: 0.75rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: var(--primary);
            color: #e2e8f0;
            box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, 0.25);
        }
        
        .form-control::placeholder {
            color: #64748b;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
            color: white;
        }
        
        .alert {
            border-radius: 0.5rem;
            border: none;
        }
        
        .alert-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .file-input-label {
            display: block;
            padding: 1rem;
            background: rgba(15, 23, 42, 0.5);
            border: 2px dashed rgba(124, 58, 237, 0.3);
            border-radius: 0.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #cbd5e1;
            font-weight: 500;
        }
        
        .file-input-label:hover {
            border-color: var(--primary);
            background: rgba(124, 58, 237, 0.1);
        }
        
        .file-input-label input[type="file"] {
            display: none;
        }
        
        .file-name {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #a78bfa;
        }
        
        .current-file {
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: rgba(124, 58, 237, 0.1);
            border: 1px solid rgba(124, 58, 237, 0.2);
            border-radius: 0.5rem;
            color: #a78bfa;
            font-size: 0.9rem;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #a78bfa;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            color: #ec4899;
        }
        
        .info-text {
            color: #94a3b8;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="manage_video.php" class="back-link"><i class="bi bi-arrow-left"></i> Back to Videos List</a>
        
        <div class="form-card">
            <h1 class="form-title"><i class="bi bi-pencil-square"></i> Edit Video</h1>

            <?php if(!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title" class="form-label"><i class="bi bi-play-btn-fill"></i> Video Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($video['title']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="artist" class="form-label"><i class="bi bi-person"></i> Artist Name</label>
                    <input type="text" class="form-control" id="artist" name="artist" value="<?= htmlspecialchars($video['artist']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="album" class="form-label"><i class="bi bi-collection"></i> Album/Channel Name</label>
                    <input type="text" class="form-control" id="album" name="album" value="<?= htmlspecialchars($video['album']) ?>">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="genre" class="form-label"><i class="bi bi-tag"></i> Genre</label>
                            <select class="form-select" id="genre" name="genre">
                                <option value="">Select Genre</option>
                                <option value="Pop" <?= $video['genre'] == 'Pop' ? 'selected' : '' ?>>Pop</option>
                                <option value="Rock" <?= $video['genre'] == 'Rock' ? 'selected' : '' ?>>Rock</option>
                                <option value="Hip-Hop" <?= $video['genre'] == 'Hip-Hop' ? 'selected' : '' ?>>Hip-Hop</option>
                                <option value="Jazz" <?= $video['genre'] == 'Jazz' ? 'selected' : '' ?>>Jazz</option>
                                <option value="Classical" <?= $video['genre'] == 'Classical' ? 'selected' : '' ?>>Classical</option>
                                <option value="Electronic" <?= $video['genre'] == 'Electronic' ? 'selected' : '' ?>>Electronic</option>
                                <option value="R&B" <?= $video['genre'] == 'R&B' ? 'selected' : '' ?>>R&B</option>
                                <option value="Country" <?= $video['genre'] == 'Country' ? 'selected' : '' ?>>Country</option>
                                <option value="Bollywood" <?= $video['genre'] == 'Bollywood' ? 'selected' : '' ?>>Bollywood</option>
                                <option value="Other" <?= $video['genre'] == 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="language" class="form-label"><i class="bi bi-translate"></i> Language</label>
                            <select class="form-select" id="language" name="language">
                                <option value="">Select Language</option>
                                <option value="English" <?= $video['language'] == 'English' ? 'selected' : '' ?>>English</option>
                                <option value="Urdu" <?= $video['language'] == 'Urdu' ? 'selected' : '' ?>>Urdu</option>
                                <option value="Hindi" <?= $video['language'] == 'Hindi' ? 'selected' : '' ?>>Hindi</option>
                                <option value="Punjabi" <?= $video['language'] == 'Punjabi' ? 'selected' : '' ?>>Punjabi</option>
                                <option value="Spanish" <?= $video['language'] == 'Spanish' ? 'selected' : '' ?>>Spanish</option>
                                <option value="French" <?= $video['language'] == 'French' ? 'selected' : '' ?>>French</option>
                                <option value="Other" <?= $video['language'] == 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="year" class="form-label"><i class="bi bi-calendar"></i> Release Year</label>
                    <input type="number" class="form-control" id="year" name="year" value="<?= htmlspecialchars($video['year']) ?>" min="1900" max="2100">
                </div>

                <div class="form-group">
                    <label for="video_link" class="form-label"><i class="bi bi-link-45deg"></i> Video Link</label>
                    <input type="url" class="form-control" id="video_link" name="video_link" value="<?= htmlspecialchars($video['file_path']) ?>" required>
                    <div class="info-text">
                        <i class="bi bi-info-circle"></i> Paste YouTube URL or any video link
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label"><i class="bi bi-chat-left"></i> Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($video['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="image_path" class="form-label"><i class="bi bi-image"></i> Thumbnail Image</label>
                    <div class="current-file">
                        <i class="bi bi-check-circle"></i> Current: <?= htmlspecialchars($video['image_path']) ?>
                    </div>
                    <label for="image_path" class="file-input-label">
                        <i class="bi bi-cloud-arrow-up"></i><br>
                        Click to upload new thumbnail or drag and drop<br>
                        <small>PNG, JPG, GIF or WEBP (max 5MB)</small>
                    </label>
                    <input type="file" id="image_path" name="image_path" accept="image/*" onchange="updateFileName(this, 'image-name')">
                    <div class="file-name" id="image-name"></div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-save"></i> Update Video
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateFileName(input, elementId) {
            const fileName = input.files[0]?.name || '';
            document.getElementById(elementId).textContent = fileName ? 'New: ' + fileName : '';
        }
    </script>
</body>
</html>
