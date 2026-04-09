<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

$music_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$success = '';

// Get current music data
$query = "SELECT * FROM music WHERE music_id = $music_id LIMIT 1";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: manage_music.php');
    exit;
}

$music = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $artist = mysqli_real_escape_string($conn, $_POST['artist']);
    $album = mysqli_real_escape_string($conn, $_POST['album']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $language = mysqli_real_escape_string($conn, $_POST['language']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $image_filename = $music['image_path'];
    $music_filename = $music['file_path'];

    // Handle image upload: detect MIME server-side and use safer unique filenames
    if (isset($_FILES['image_path']) && $_FILES['image_path']['error'] == 0) {
        $image_file = $_FILES['image_path'];
        $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        // server-side check using finfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $detected_type = finfo_file($finfo, $image_file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($detected_type, $allowed_image_types)) {
            $error = "Cover image must be JPG, PNG, GIF, or WebP!";
        } elseif ($image_file['size'] > 5 * 1024 * 1024) {
            $error = "Image size must be less than 5MB!";
        } else {
            $old_image_path = '../uploads/covers/' . $music['image_path'];
            $image_filename = 'cover_' . uniqid() . '_' . basename($image_file['name']);
            $image_path = '../uploads/covers/' . $image_filename;

            if (move_uploaded_file($image_file['tmp_name'], $image_path)) {
                // only remove old file after successfully storing new one
                if (!empty($music['image_path']) && file_exists($old_image_path)) unlink($old_image_path);
            } else {
                $error = "Failed to upload cover image!";
            }
        }
    }

    // Handle music file upload with server-side MIME detection and safe filename
    if (isset($_FILES['music_file']) && $_FILES['music_file']['error'] == 0) {
        $file = $_FILES['music_file'];
        $allowed_music_types = ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/x-wav', 'audio/x-pn-wav'];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $detected_music = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($detected_music, $allowed_music_types)) {
            $error = "Music file must be MP3, WAV, or OGG!";
        } elseif ($file['size'] > 50 * 1024 * 1024) {
            $error = "Music file size must be less than 50MB!";
        } else {
            $old_music_path = '../uploads/music/' . $music['file_path'];
            $music_filename = 'music_' . uniqid() . '_' . basename($file['name']);
            $music_path = '../uploads/music/' . $music_filename;

            if (move_uploaded_file($file['tmp_name'], $music_path)) {
                if (!empty($music['file_path']) && file_exists($old_music_path)) unlink($old_music_path);
            } else {
                $error = "Failed to upload music file!";
            }
        }
    }

    if (empty($error)) {
        $update_query = "UPDATE music SET title='$title', artist='$artist', album='$album', genre='$genre', language='$language', year='$year', image_path='$image_filename', file_path='$music_filename', description='$description' WHERE music_id = $music_id";

        if (mysqli_query($conn, $update_query)) {
            header('Location: manage_music.php?msg=updated');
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
    <title>Edit Music - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #e2e8f0;
        }

        .container {
            max-width: 900px;
            margin-top: 40px;
        }

        .back-link {
            color: #a78bfa;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 1.25rem;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 14px;
            padding: 2rem;
            border: 1px solid rgba(124, 58, 237, .08);
            backdrop-filter: blur(6px);
        }

        .form-title {
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            color: #cbd5e1;
            font-weight: 600;
            display: block;
            margin-bottom: .5rem;
        }

        .form-control,
        .form-select {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(124, 58, 237, .12);
            color: #fff;
        }

        .file-input-label {
            border: 1.2px dashed rgba(148, 163, 184, 0.12);
            padding: 1rem;
            border-radius: .5rem;
            display: block;
            text-align: center;
            color: #94a3b8;
            cursor: pointer;
        }

        .file-name {
            color: #a78bfa;
            font-size: .9rem;
            margin-top: .5rem;
        }

        .btn-save {
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            border: none;
            color: white;
            padding: .7rem 1.2rem;
            border-radius: 8px;
            font-weight: 700;
        }

        .thumb-preview {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.06);
            display: inline-block;
            margin-right: 1rem;
        }

        .current-file {
            color: #94a3b8;
            font-size: .9rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="manage_music.php" class="back-link"><i class="bi bi-arrow-left"></i> Back to Music List</a>

        <div class="form-card">
            <h1 class="form-title"><i class="bi bi-pencil-square"></i> Edit Music</h1>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="form-label" for="title">Song Title *</label>
                            <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($music['title']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="artist">Artist *</label>
                            <input type="text" id="artist" name="artist" class="form-control" value="<?php echo htmlspecialchars($music['artist']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="album">Album</label>
                            <input type="text" id="album" name="album" class="form-control" value="<?php echo htmlspecialchars($music['album']); ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="genre">Genre</label>
                                    <select id="genre" name="genre" class="form-select">
                                        <option value="">Select Genre</option>
                                        <?php $genres = ['Pop', 'Rock', 'Hip-Hop', 'Jazz', 'Classical', 'Electronic', 'R&B', 'Country', 'Bollywood', 'Other'];
                                        foreach ($genres as $g): ?>
                                            <option value="<?php echo $g; ?>" <?php echo ($music['genre'] === $g) ? 'selected' : ''; ?>><?php echo $g; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="language">Language</label>
                                    <select id="language" name="language" class="form-select">
                                        <option value="">Select Language</option>
                                        <?php $langs = ['English', 'Urdu', 'Hindi', 'Punjabi', 'Spanish', 'French', 'Other'];
                                        foreach ($langs as $l): ?>
                                            <option value="<?php echo $l; ?>" <?php echo ($music['language'] === $l) ? 'selected' : ''; ?>><?php echo $l; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="year">Release Year</label>
                            <input type="number" id="year" name="year" class="form-control" value="<?php echo htmlspecialchars($music['year']); ?>" min="1900" max="2100">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <textarea name="description" id="description" rows="4" class="form-control"><?php echo htmlspecialchars($music['description']); ?></textarea>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn-save">Save Changes</button>
                            <a href="manage_music.php" class="btn btn-outline-light">Cancel</a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="text-align:center;">
                            <p class="form-label">Current Cover</p>
                            <div style="margin-bottom: .75rem;">
                                <?php if (!empty($music['image_path']) && file_exists(__DIR__ . '/../uploads/covers/' . $music['image_path'])): ?>
                                    <div class="thumb-preview"><img id="new-cover-preview" src="../uploads/covers/<?php echo htmlspecialchars($music['image_path']); ?>" alt="cover" style="width:100%;height:100%;object-fit:cover;"></div>
                                <?php else: ?>
                                    <div class="thumb-preview" style="display:flex;align-items:center;justify-content:center;color:#a78bfa;"><i class="bi bi-image" style="font-size:32px"></i></div>
                                <?php endif; ?>
                            </div>

                            <label for="image_path" class="file-input-label">Upload New Cover (optional)</label>
                            <input type="file" id="image_path" name="image_path" accept="image/*" onchange="updateCoverPreview(this, 'img-name')">
                            <div class="file-name" id="img-name"></div>

                            <hr style="border-color: rgba(255,255,255,0.06); margin:1.25rem 0;">

                            <p class="form-label">Current Music File</p>
                            <?php if (!empty($music['file_path']) && file_exists(__DIR__ . '/../uploads/music/' . $music['file_path'])): ?>
                                <div class="current-file"><?php echo htmlspecialchars($music['file_path']); ?></div>
                                <div style="margin-top:.5rem;">
                                    <audio controls style="width:100%;" id="current-audio">
                                        <source src="../uploads/music/<?php echo htmlspecialchars($music['file_path']); ?>" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                            <?php else: ?>
                                <div class="current-file text-muted">No music file present</div>
                            <?php endif; ?>

                            <label for="music_file" class="file-input-label" style="margin-top: .75rem;">Upload New Music File (optional)</label>
                            <input type="file" id="music_file" name="music_file" accept="audio/*" onchange="updateMusicPreview(this, 'music-name')">
                            <div class="file-name" id="music-name"></div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateCoverPreview(input, elementId) {
            const file = input.files[0];
            document.getElementById(elementId).textContent = file ? 'Selected: ' + file.name : '';

            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.getElementById('new-cover-preview');
                    if (img) img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        function updateMusicPreview(input, elementId) {
            const file = input.files[0];
            document.getElementById(elementId).textContent = file ? 'Selected: ' + file.name : '';

            if (file) {
                // create/update audio preview using a blob URL
                let audio = document.getElementById('current-audio');
                if (!audio) {
                    audio = document.createElement('audio');
                    audio.id = 'current-audio';
                    audio.controls = true;
                    audio.style.width = '100%';
                    // find the location to insert audio preview (after file-name div)
                    const parent = input.parentNode;
                    const fileNameEl = parent.querySelector('.file-name');
                    if (fileNameEl && fileNameEl.nextSibling) {
                        parent.insertBefore(audio, fileNameEl.nextSibling);
                    } else {
                        parent.appendChild(audio);
                    }
                }
                try {
                    audio.src = URL.createObjectURL(file);
                } catch (e) {
                    console.warn('Could not create audio preview', e);
                }
            }
        }
    </script>
</body>

</html>