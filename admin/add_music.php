<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $artist = mysqli_real_escape_string($conn, $_POST['artist']);
    $album = mysqli_real_escape_string($conn, $_POST['album']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $language = mysqli_real_escape_string($conn, $_POST['language']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Validation
    if(empty($title) || empty($artist)) {
        $error = "Title and Artist are required!";
    } elseif(!isset($_FILES['music_file']) || $_FILES['music_file']['error'] != 0) {
        $error = "Please upload a music file!";
    } elseif(!isset($_FILES['image_path']) || $_FILES['image_path']['error'] != 0) {
        $error = "Please upload a cover image!";
    } else {
        $music_file = $_FILES['music_file'];
        $image_file = $_FILES['image_path'];

        // Validate file types
        $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $allowed_music_types = ['audio/mpeg', 'audio/wav', 'audio/ogg'];

        if(!in_array($image_file['type'], $allowed_image_types)) {
            $error = "Cover image must be JPG, PNG, GIF, or WebP!";
        } elseif(!in_array($music_file['type'], $allowed_music_types)) {
            $error = "Music file must be MP3, WAV, or OGG!";
        } elseif($image_file['size'] > 5 * 1024 * 1024) {
            $error = "Image size must be less than 5MB!";
        } elseif($music_file['size'] > 50 * 1024 * 1024) {
            $error = "Music file size must be less than 50MB!";
        } else {
            // Generate unique filenames
            $image_filename = 'cover_' . time() . '_' . basename($image_file['name']);
            $music_filename = 'music_' . time() . '_' . basename($music_file['name']);

            $image_path = '../uploads/covers/' . $image_filename;
            $music_path = '../uploads/music/' . $music_filename;

            // Move uploaded files
            if(move_uploaded_file($image_file['tmp_name'], $image_path) && 
               move_uploaded_file($music_file['tmp_name'], $music_path)) {
                
                // Insert into database
                $query = "INSERT INTO music (title, artist, album, genre, language, year, image_path, file_path, description, created_at) 
                         VALUES ('$title', '$artist', '$album', '$genre', '$language', '$year', '$image_filename', '$music_filename', '$description', NOW())";
                
                if(mysqli_query($conn, $query)) {
                    $success = "Music added successfully!";
                    // Redirect after success
                    header('Location: manage_music.php?msg=added');
                    exit;
                } else {
                    $error = "Database error: " . mysqli_error($conn);
                    unlink($image_path);
                    unlink($music_path);
                }
            } else {
                $error = "Failed to upload files!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Music - Admin Panel</title>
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
        
        .alert-success {
            background: rgba(34, 197, 94, 0.2);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.3);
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
    </style>
</head>
<body>
    <div class="container">
        <a href="manage_music.php" class="back-link"><i class="bi bi-arrow-left"></i> Back to Music List</a>
        
        <div class="form-card">
            <h1 class="form-title"><i class="bi bi-music-note-beamed"></i> Add New Music</h1>

            <?php if(!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title" class="form-label"><i class="bi bi-music-note"></i> Song Title *</label>
                    <input type="text" class="form-control" id="title" name="title" placeholder="Enter song title" required>
                </div>

                <div class="form-group">
                    <label for="artist" class="form-label"><i class="bi bi-person"></i> Artist Name *</label>
                    <input type="text" class="form-control" id="artist" name="artist" placeholder="Enter artist name" required>
                </div>

                <div class="form-group">
                    <label for="album" class="form-label"><i class="bi bi-collection"></i> Album Name</label>
                    <input type="text" class="form-control" id="album" name="album" placeholder="Enter album name">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="genre" class="form-label"><i class="bi bi-tag"></i> Genre</label>
                            <select class="form-select" id="genre" name="genre">
                                <option value="">Select Genre</option>
                                <option value="Pop">Pop</option>
                                <option value="Rock">Rock</option>
                                <option value="Hip-Hop">Hip-Hop</option>
                                <option value="Jazz">Jazz</option>
                                <option value="Classical">Classical</option>
                                <option value="Electronic">Electronic</option>
                                <option value="R&B">R&B</option>
                                <option value="Country">Country</option>
                                <option value="Bollywood">Bollywood</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="language" class="form-label"><i class="bi bi-translate"></i> Language</label>
                            <select class="form-select" id="language" name="language">
                                <option value="">Select Language</option>
                                <option value="English">English</option>
                                <option value="Urdu">Urdu</option>
                                <option value="Hindi">Hindi</option>
                                <option value="Punjabi">Punjabi</option>
                                <option value="Spanish">Spanish</option>
                                <option value="French">French</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="year" class="form-label"><i class="bi bi-calendar"></i> Release Year</label>
                    <input type="number" class="form-control" id="year" name="year" placeholder="2024" min="1900" max="2100">
                </div>

                <div class="form-group">
                    <label for="description" class="form-label"><i class="bi bi-chat-left"></i> Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter music description"></textarea>
                </div>

                <div class="form-group">
                    <label for="image_path" class="form-label"><i class="bi bi-image"></i> Cover Image *</label>
                    <label for="image_path" class="file-input-label">
                        <i class="bi bi-cloud-arrow-up"></i><br>
                        Click to upload or drag and drop<br>
                        <small>PNG, JPG, GIF or WEBP (max 5MB)</small>
                    </label>
                    <input type="file" id="image_path" name="image_path" accept="image/*" required onchange="updateFileName(this, 'image-name')">
                    <div class="file-name" id="image-name"></div>
                </div>

                <div class="form-group">
                    <label for="music_file" class="form-label"><i class="bi bi-file-music"></i> Music File *</label>
                    <label for="music_file" class="file-input-label">
                        <i class="bi bi-cloud-arrow-up"></i><br>
                        Click to upload or drag and drop<br>
                        <small>MP3, WAV or OGG (max 50MB)</small>
                    </label>
                    <input type="file" id="music_file" name="music_file" accept="audio/*" required onchange="updateFileName(this, 'music-name')">
                    <div class="file-name" id="music-name"></div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-plus-circle"></i> Add Music
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateFileName(input, elementId) {
            const fileName = input.files[0]?.name || '';
            document.getElementById(elementId).textContent = fileName ? 'Selected: ' + fileName : '';
        }
    </script>
</body>
</html>
