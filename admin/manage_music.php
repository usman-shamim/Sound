<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

// Handle delete
if(isset($_GET['delete_id'])) {
    $music_id = intval($_GET['delete_id']);
    
    // Get music details first to delete files
    $query = "SELECT file_path, image_path FROM music WHERE music_id = $music_id LIMIT 1";
    $result = mysqli_query($conn, $query);
    $music = mysqli_fetch_assoc($result);
    
    if($music) {
        // Delete files
        $music_file = '../uploads/music/' . $music['file_path'];
        $image_file = '../uploads/covers/' . $music['image_path'];
        
        if(file_exists($music_file)) unlink($music_file);
        if(file_exists($image_file)) unlink($image_file);
        
        // Delete from database
        $delete_query = "DELETE FROM music WHERE music_id = $music_id";
        if(mysqli_query($conn, $delete_query)) {
            header('Location: manage_music.php?msg=deleted');
            exit;
        }
    }
}

// Get all music
$query = "SELECT * FROM music ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
$music_count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Music - Admin Panel</title>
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
        
        .page-header {
            background: rgba(30, 41, 59, 0.6);
            border-bottom: 1px solid rgba(124, 58, 237, 0.15);
            padding: 2rem;
            margin-bottom: 2rem;
            border-radius: 1rem;
        }
        
        .page-header h1 {
            color: #a78bfa;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .page-header p {
            color: #cbd5e1;
            margin: 0;
        }
        
        .btn-add-music {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-add-music:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
            color: white;
        }
        
        /* card container for table — white sheet like the screenshot */
        .music-table {
            background: #fff; /* white sheet */
            border: 1px solid rgba(124, 58, 237, 0.08);
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(2,6,23,0.45);
        }

        .table {
            margin: 0;
            color: #0f172a; /* dark text for table rows */
        }

        /* purple header row */
        .table thead {
            background: linear-gradient(90deg, rgba(124,58,237,0.06), rgba(236,72,153,0.02));
            border-bottom: 1px solid rgba(124, 58, 237, 0.12);
        }

        .table thead th {
            color: #7c3aed; /* purple header text */
            font-weight: 700;
            border: none;
            padding: 1rem 1.25rem;
            text-transform: none;
            letter-spacing: .2px;
            font-size: 0.98rem;
        }
        
        .table tbody tr {
            border-bottom: 1px solid rgba(124, 58, 237, 0.1);
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(124, 58, 237, 0.1);
        }
        
        .table tbody td {
            padding: 1.05rem 1.25rem;
            vertical-align: middle;
            border: none;
            color: #1f2937;
        }
        
        .music-title {
            font-weight: 700;
            color: #0f172a;
            font-size: 1rem;
            margin-bottom: 0.15rem;
        }
        
        .music-artist {
            color: #6b7280; /* muted */
            font-size: 0.9rem;
        }
        
        .album-name {
            color: #6b7280;
            font-size: 0.9rem;
        }

        /* small thumbnail inside title column */
        .title-cell { display:flex; align-items:center; gap: .85rem; }
        .title-cell .thumb-small { width:72px; height:72px; border-radius:8px; overflow:hidden; flex-shrink:0; background: linear-gradient(135deg,#f3f0ff, #fdecef); display:flex; align-items:center; justify-content:center; }
        .title-cell .thumb-small img { width:100%; height:100%; object-fit:cover; }
        
        .btn-edit, .btn-delete {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .btn-edit {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
        }
        
        .btn-edit:hover {
            background: rgba(59, 130, 246, 0.4);
        }
        
        .btn-delete {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
        
        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.4);
        }
        
        .no-music {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }
        
        .no-music i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .alert {
            border-radius: 0.5rem;
            border: none;
        }
        
        .alert-success {
            background: rgba(34, 197, 94, 0.2);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.3);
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
    <div class="container-fluid p-4">
        <a href="../admin-dashboard.php" class="back-link"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
        
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-music-note-list"></i> Manage Music</h1>
                <p>Total Music: <?= $music_count ?></p>
            </div>
            <a href="add_music.php" class="btn-add-music">
                <i class="bi bi-plus-circle"></i> Add New Music
            </a>
        </div>
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> Music deleted successfully!
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="music-table">
            <?php if($music_count > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Artist</th>
                            <th>Album</th>
                            <th>Genre</th>
                            <th>Language</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <div class="title-cell">
                                        <div class="thumb-small">
                                            <?php if(!empty($row['image_path'])): ?>
                                                <img src="../uploads/covers/<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                                            <?php else: ?>
                                                <i class="bi bi-music-note-beamed" style="color: rgba(15,23,42,0.15); font-size: 1.5rem;"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="music-title"><?= htmlspecialchars($row['title']) ?></div>
                                            <div class="music-artist"><?= htmlspecialchars($row['artist']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="music-artist"><?= htmlspecialchars($row['artist']) ?></div>
                                </td>
                                <td>
                                    <div class="album-name"><?= htmlspecialchars($row['album']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($row['genre']) ?></td>
                                <td><?= htmlspecialchars($row['language']) ?></td>
                                <td><?= htmlspecialchars($row['year']) ?></td>
                                <td>
                                    <a href="edit_music.php?id=<?= $row['music_id'] ?>" class="btn-edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="manage_music.php?delete_id=<?= $row['music_id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this music?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-music">
                    <i class="bi bi-music-note"></i>
                    <h3>No Music Found</h3>
                    <p>Start by adding your first music track</p>
                    <a href="add_music.php" class="btn-add-music">
                        <i class="bi bi-plus-circle"></i> Add First Music
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
