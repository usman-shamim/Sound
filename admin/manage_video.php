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
    $video_id = intval($_GET['delete_id']);
    
    // Get video details first to delete files
    $query = "SELECT image_path FROM videos WHERE video_id = $video_id LIMIT 1";
    $result = mysqli_query($conn, $query);
    $video = mysqli_fetch_assoc($result);
    
    if($video) {
        // Delete thumbnail file
        $image_file = '../uploads/covers/' . $video['image_path'];
        if(file_exists($image_file)) unlink($image_file);
        
        // Delete from database
        $delete_query = "DELETE FROM videos WHERE video_id = $video_id";
        if(mysqli_query($conn, $delete_query)) {
            header('Location: manage_video.php?msg=deleted');
            exit;
        }
    }
}

// Get all videos
$query = "SELECT * FROM videos ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
$video_count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Videos - Admin Panel</title>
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
        
        .btn-add-video {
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
        
        .btn-add-video:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
            color: white;
        }
        
        .video-table {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(124, 58, 237, 0.15);
            border-radius: 1rem;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .table {
            margin: 0;
            color: #e2e8f0;
        }
        
        .table thead {
            background: rgba(15, 23, 42, 0.8);
            border-bottom: 1px solid rgba(124, 58, 237, 0.2);
        }
        
        .table thead th {
            color: #a78bfa;
            font-weight: 600;
            border: none;
            padding: 1rem;
        }
        
        .table tbody tr {
            border-bottom: 1px solid rgba(124, 58, 237, 0.1);
            transition: all 0.3s ease;
            background: transparent; /* ensure dark theme shows through */
        }
        
        .table tbody tr:hover {
            background: rgba(124, 58, 237, 0.1);
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border: none;
            background: transparent !important; /* prevent default white cells */
            color: #e2e8f0 !important; /* ensure text is visible on dark background */
        }
        
        .video-title {
            font-weight: 700;
            color: #ffffff;
            font-size: 0.95rem;
            white-space: normal; /* allow wrapping so long titles are visible */
            overflow: visible;
            text-overflow: unset;
            max-width: 100%;
            word-break: break-word;
        }

        .thumb-sm {
            width: 68px;
            height: 48px;
            border-radius: 6px;
            object-fit: cover;
            background: linear-gradient(135deg, rgba(124,58,237,0.06), rgba(236,72,153,0.04));
            display: inline-block;
            flex-shrink: 0;
        }

        .title-cell {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .video-artist {
            color: #cbd5e1;
            font-size: 0.9rem;
        }
        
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
        
        .no-videos {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }
        
        .no-videos i {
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
                <h1><i class="bi bi-play-btn-fill"></i> Manage Videos</h1>
                <p>Total Videos: <?= $video_count ?></p>
            </div>
            <a href="add_video.php" class="btn-add-video">
                <i class="bi bi-plus-circle"></i> Add New Video
            </a>
        </div>
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> Video deleted successfully!
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="video-table">
            <?php if($video_count > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Artist</th>
                            <th>Genre</th>
                            <th>Language</th>
                            <th>Year</th>
                            <th>Video Link</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <?php
                                        $titleText = trim($row['title'] ?? '');
                                        if ($titleText === '') $titleText = 'Untitled Video';
                                        // show full title in admin list (no truncation) so long headings are visible
                                        $displayTitle = $titleText;
                                        $thumb = !empty($row['image_path']) ? ('../uploads/covers/' . $row['image_path']) : '';
                                    ?>
                                    <div class="title-cell">
                                        <?php if ($thumb && file_exists(__DIR__ . '/../uploads/covers/' . $row['image_path'])): ?>
                                            <img src="<?= htmlspecialchars($thumb) ?>" alt="thumb" class="thumb-sm">
                                        <?php else: ?>
                                            <div class="thumb-sm d-flex align-items-center justify-content-center text-muted"><i class="bi bi-play-btn-fill" style="font-size:1.1rem; opacity:0.65"></i></div>
                                        <?php endif; ?>
                                        <div style="min-width:0">
                                            <div class="video-title" title="<?= htmlspecialchars($titleText) ?>"><?= htmlspecialchars($displayTitle) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="video-artist"><?= htmlspecialchars($row['artist']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($row['genre']) ?></td>
                                <td><?= htmlspecialchars($row['language']) ?></td>
                                <td><?= htmlspecialchars($row['year']) ?></td>
                                <td>
                                    <button type="button" class="btn-edit" onclick="playVideo('<?= htmlspecialchars(addslashes($row['file_path'])) ?>')" title="Preview Video">
                                        <i class="bi bi-play-fill"></i> Preview
                                    </button>
                                </td>
                                <td>
                                    <a href="edit_video.php?id=<?= $row['video_id'] ?>" class="btn-edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="manage_video.php?delete_id=<?= $row['video_id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this video?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-videos">
                    <i class="bi bi-play-btn"></i>
                    <h3>No Videos Found</h3>
                    <p>Start by adding your first video</p>
                    <a href="add_video.php" class="btn-add-video">
                        <i class="bi bi-plus-circle"></i> Add First Video
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Video preview modal (admin) -->
        <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content bg-transparent border-0">
                    <div class="modal-body p-0">
                        <div class="ratio ratio-16x9">
                            <iframe id="videoModalIframe" src="" allow="autoplay; encrypted-media" allowfullscreen style="display:block; border:0; width:100%; height:100%;"></iframe>
                            <video id="videoModalVideo" controls style="display:none; width:100%; height:100%; background:#000;"></video>
                        </div>
                    </div>
                    <div class="modal-footer bg-transparent border-0 justify-content-start p-2">
                        <button type="button" class="btn btn-sm btn-outline-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
                function playVideo(videoPath) {
                        let abs = videoPath;
                        try { abs = new URL(videoPath, window.location.href).href; } catch (e) { }

                        function getYouTubeId(url) {
                                const m = url.match(/(?:v=|\/embed\/|youtu\.be\/) ?([a-zA-Z0-9_-]{6,})/i);
                                if (m && m[1]) return m[1];
                                try { const u = new URL(url); return u.searchParams.get('v'); } catch(e) { return null; }
                        }

                        const vid = getYouTubeId(abs);
                        const modalEl = document.getElementById('videoModal');
                        const iframe = document.getElementById('videoModalIframe');
                        const html5 = document.getElementById('videoModalVideo');

                        if (iframe) iframe.src = '';
                        if (html5) { html5.pause(); html5.removeAttribute('src'); html5.load && html5.load(); }

                        if (vid) {
                                const embed = 'https://www.youtube.com/embed/' + vid + '?rel=0&autoplay=1&playsinline=1';
                                if (iframe) { iframe.src = embed; iframe.style.display = ''; html5.style.display = 'none'; }
                        } else {
                                if (html5) { html5.src = abs; html5.style.display = ''; html5.play && html5.play().catch(() => {}); iframe.style.display = 'none'; }
                        }

                        if (modalEl) {
                                const bsModal = new bootstrap.Modal(modalEl);
                                bsModal.show();
                                modalEl.addEventListener('hidden.bs.modal', function cleanup() {
                                        if (iframe) iframe.src = '';
                                        if (html5) { html5.pause(); html5.removeAttribute('src'); html5.load && html5.load(); }
                                        modalEl.removeEventListener('hidden.bs.modal', cleanup);
                                });
                        } else {
                                window.open(abs, '_blank');
                        }
                }
        </script>
</body>
</html>
