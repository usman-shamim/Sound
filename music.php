<?php
include('includes/config.php');
if (session_status() === PHP_SESSION_NONE) session_start();
// Force login-first: redirect to login.php if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle search filters
$query = "SELECT * FROM music WHERE 1=1";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query .= " AND (title LIKE '%$search%' OR artist LIKE '%$search%' OR album LIKE '%$search%')";
}

if (isset($_GET['genre']) && !empty($_GET['genre'])) {
    $genre = mysqli_real_escape_string($conn, $_GET['genre']);
    $query .= " AND genre = '$genre'";
}

if (isset($_GET['language']) && !empty($_GET['language'])) {
    $language = mysqli_real_escape_string($conn, $_GET['language']);
    $query .= " AND language = '$language'";
}

if (isset($_GET['artist']) && !empty($_GET['artist'])) {
    $artist = mysqli_real_escape_string($conn, $_GET['artist']);
    $query .= " AND artist = '$artist'";
}

if (isset($_GET['year']) && !empty($_GET['year'])) {
    $year = mysqli_real_escape_string($conn, $_GET['year']);
    $query .= " AND year = '$year'";
}

$query .= " ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// helper: check if a row's created_at is within the last 7 days
function isNew($createdAt)
{
    if (empty($createdAt)) return false;
    $createdTime = strtotime($createdAt);
    if (!$createdTime) return false;
    return (time() - $createdTime) <= (7 * 24 * 60 * 60);
}

// Get unique values for filters
$genres = mysqli_query($conn, "SELECT DISTINCT genre FROM music WHERE genre IS NOT NULL AND genre != '' ORDER BY genre");
$languages = mysqli_query($conn, "SELECT DISTINCT language FROM music WHERE language IS NOT NULL AND language != '' ORDER BY language");
$artists = mysqli_query($conn, "SELECT DISTINCT artist FROM music ORDER BY artist");
$years = mysqli_query($conn, "SELECT DISTINCT year FROM music WHERE year IS NOT NULL ORDER BY year DESC");
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Music Library — SOUND Group</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .hero h1,
        .navbar-brand,
        .section-heading h2 {
            font-family: Poppins, sans-serif;
            -webkit-text-fill-color: transparent
        }

        .meta,
        .sub,
        .title {
            white-space: nowrap;
            text-overflow: ellipsis
        }

        .col-panel,
        .hero,
        .navbar,
        footer {
            backdrop-filter: blur(10px)
        }
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --primary-light: #a78bfa;
            --secondary: #ec4899;
            --accent: #06b6d4;
            --dark: #0f172a;
            --gray-100: #f8fafc;
            --gray-200: #e2e8f0;
            --gray-600: #475569;
            --gray-800: #1e293b;
        }
        /* footer styling removed — centralized in includes/footer.php */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        body {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: var(--gray-800);
            min-height: 100vh
        }

        .navbar {
            background: rgba(15, 23, 42, .95);
            border-bottom: 1px solid rgba(124, 58, 237, .1);
            padding: .75rem 0;
            position: sticky;
            top: 0;
            z-index: 1000
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: "Poppins", sans-serif;
            letter-spacing: -1px
        }

        .navbar-brand i {
            margin-right: .5rem
        }

        .navbar-nav .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            transition: all .3s ease;
            position: relative
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary) !important
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: width .3s ease
        }

        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {
            width: 100%
        }

        .navbar .btn {
            font-weight: 600;
            border-radius: .5rem;
            padding: .5rem 1.25rem;
            transition: all .3s ease;
            font-size: .9rem
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: 0
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, .3)
        }

        .btn-outline-secondary {
            color: #94a3b8;
            border: 1.5px solid rgba(124, 58, 237, .3);
            transition: all .3s ease
        }

        .btn-outline-secondary:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary)
        }

        .review-trigger {
            transition: all 0.3s ease !important;
        }

        .review-trigger:hover {
            background: linear-gradient(135deg, #c2185b, #a855f7) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 10px 30px rgba(236, 72, 153, 0.4) !important;
            border-color: rgba(236, 72, 153, 0.8) !important;
        }

        .review-trigger:active {
            transform: translateY(0) !important;
        }

        .page-header {
            padding: 3rem 0;
            text-align: center;
            margin-bottom: 2rem
        }

        .page-header h1 {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem
        }

        .page-header p {
            font-size: 1.1rem;
            color: #cbd5e1;
            max-width: 600px;
            margin: 0 auto
        }

        .music-card {
            background: rgba(30, 41, 59, .6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(124, 58, 237, .15);
            border-radius: 1rem;
            overflow: hidden;
            transition: all .3s ease;
            display: flex;
            flex-direction: column;
            height: 100%
        }

        .music-card:hover {
            background: rgba(30, 41, 59, .8);
            border-color: rgba(124, 58, 237, .3);
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(124, 58, 237, .2)
        }

        .music-card-img {
            position: relative;
            height: 250px;
            overflow: hidden
        }

        /* NEW badge on media cards */
        .new-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 6px 8px;
            border-radius: 6px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 6px 18px rgba(0,0,0,0.45);
            z-index: 30;
            animation: pulse-new 1.8s ease-in-out infinite;
        }

        @keyframes pulse-new {
            0% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-3px) scale(1.02); box-shadow: 0 10px 30px rgba(124,58,237,0.25); }
            100% { transform: translateY(0) scale(1); }
        }

        .music-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .3s ease
        }

        .music-card:hover .music-card-img img {
            transform: scale(1.05)
        }

        .music-card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, .4);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity .3s ease
        }

        .music-card:hover .music-card-overlay {
            opacity: 1
        }

        .play-icon-large {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            cursor: pointer;
            transition: all .3s ease;
            box-shadow: 0 8px 30px rgba(124, 58, 237, .4)
        }

        .play-icon-large:hover {
            transform: scale(1.15);
            box-shadow: 0 12px 40px rgba(124, 58, 237, .6)
        }

        .music-card-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column
        }

        .music-card-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            margin-bottom: .5rem;
            line-height: 1.3
        }

        .music-card-artist {
            color: var(--primary);
            font-weight: 600;
            font-size: .9rem;
            margin-bottom: 1rem
        }

        .music-card-meta {
            color: #94a3b8;
            font-size: .85rem;
            margin-bottom: 1rem;
            flex: 1
        }

        .music-card-meta span {
            display: block;
            margin-bottom: .4rem
        }

        .music-controls {
            display: flex;
            gap: .75rem;
            margin-top: auto
        }

        .music-btn {
            flex: 1;
            padding: .7rem;
            border: 1.5px solid rgba(124, 58, 237, .3);
            background: transparent;
            color: #cbd5e1;
            border-radius: .5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            font-size: .9rem
        }

        .music-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary)
        }

        .music-btn.play {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: 0;
            color: white
        }

        .music-btn.play:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            box-shadow: 0 8px 20px rgba(124, 58, 237, .3)
        }

        .audio-player {
            width: 100%;
            margin: 1rem 0;
            outline: none
        }

        .music-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem
        }

        @media (max-width: 1200px) {
            .music-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem
            }
        }

        @media (max-width: 768px) {
            .music-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem
            }

            .page-header h1 {
                font-size: 2rem
            }

            .music-card-img {
                height: 200px
            }
        }

        /* footer styles removed — centralized in includes/footer.php */

        ::-webkit-scrollbar {
            width: 8px
        }

        ::-webkit-scrollbar-track {
            background: rgba(124, 58, 237, .05)
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            border-radius: 4px
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, var(--primary-dark), #c2185b)
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2rem
            }

            .music-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem
            }

            .music-card-img {
                height: 200px
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index2.php">
                <i class="bi bi-music-note-beamed"></i> SOUND
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" style="background: rgba(124, 58, 237, 0.2);">
                <i class="bi bi-list" style="color: white; font-size: 1.25rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index2.php">
                            <i class="bi bi-house-fill"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="music.php">
                            <i class="bi bi-music-note-list"></i> Music
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="videos.php">
                            <i class="bi bi-play-btn-fill"></i> Videos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">
                            <i class="bi bi-envelope"></i> Contact
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3 ms-lg-4 pt-3 pt-lg-0">
                    <?php if((isset($_SESSION['fullname']) && !empty($_SESSION['fullname'])) || (isset($_SESSION['admin_name']) && !empty($_SESSION['admin_name']))): ?>
                        <?php $displayName = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : $_SESSION['admin_name']; ?>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small">Welcome,</span>
                            <span style="color: #fff; font-weight:700;"><?php echo htmlspecialchars($displayName); ?></span>
                            <span class="d-none d-lg-inline" style="font-size:1.2rem;">&nbsp;👋</span>
                            <a href="logout.php" class="btn btn-link text-white small" style="margin-left:8px; text-decoration:none;">Logout</a>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                    <?php endif; ?>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-music-note-beamed"></i> Music Library</h1>
            <p>Explore our curated collection of latest hits, trending songs, and timeless classics</p>
        </div>
    </section>

    <!-- Search & Filter Section -->
    <section style="background: rgba(124, 58, 237, 0.05); border-bottom: 1px solid rgba(124, 58, 237, .1); padding: 2rem 0;">
        <div class="container">
            <form method="GET" action="music.php" style="margin-bottom: 1rem;">
                <div class="row g-3">
                    <!-- Search Box -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <input type="text" name="search" class="form-control" placeholder="🔍 Search by title, artist, or album..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="background: rgba(30, 41, 59, .6); border: 1px solid rgba(124, 58, 237, .2); color: #cbd5e1;">
                    </div>

                    <!-- Genre Filter -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <select name="genre" class="form-control" style="background: rgba(30, 41, 59, .6); border: 1px solid rgba(124, 58, 237, .2); color: #cbd5e1;">
                            <option value="">All Genres</option>
                            <?php
                            while ($genreRow = mysqli_fetch_assoc($genres)) {
                                $selected = (isset($_GET['genre']) && $_GET['genre'] == $genreRow['genre']) ? 'selected' : '';
                                echo '<option value="' . htmlspecialchars($genreRow['genre']) . '" ' . $selected . '>' . htmlspecialchars($genreRow['genre']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Language Filter -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <select name="language" class="form-control" style="background: rgba(30, 41, 59, .6); border: 1px solid rgba(124, 58, 237, .2); color: #cbd5e1;">
                            <option value="">All Languages</option>
                            <?php
                            while ($langRow = mysqli_fetch_assoc($languages)) {
                                $selected = (isset($_GET['language']) && $_GET['language'] == $langRow['language']) ? 'selected' : '';
                                echo '<option value="' . htmlspecialchars($langRow['language']) . '" ' . $selected . '>' . htmlspecialchars($langRow['language']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Year Filter -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <select name="year" class="form-control" style="background: rgba(30, 41, 59, .6); border: 1px solid rgba(124, 58, 237, .2); color: #cbd5e1;">
                            <option value="">All Years</option>
                            <?php
                            while ($yearRow = mysqli_fetch_assoc($years)) {
                                $selected = (isset($_GET['year']) && $_GET['year'] == $yearRow['year']) ? 'selected' : '';
                                echo '<option value="' . htmlspecialchars($yearRow['year']) . '" ' . $selected . '>' . htmlspecialchars($yearRow['year']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Search Button -->
                    <div class="col-12 col-lg-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>

            <!-- Clear Filters Link -->
            <?php if (isset($_GET['search']) || isset($_GET['genre']) || isset($_GET['language']) || isset($_GET['year'])): ?>
                <a href="music.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Clear Filters
                </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Music Cards -->
    <section class="container">
        <div class="music-grid">
            <?php
            // We already built $query and fetched $result above using applied filters/search terms.
                        $hasFilters = (isset($_GET['search']) && trim($_GET['search']) !== '') || (isset($_GET['genre']) && $_GET['genre'] !== '') || (isset($_GET['language']) && $_GET['language'] !== '') || (isset($_GET['year']) && $_GET['year'] !== '') || (isset($_GET['artist']) && $_GET['artist'] !== '');

                        if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $title = htmlspecialchars($row['title']);
                    $artist = htmlspecialchars($row['artist']);
                    $album = htmlspecialchars($row['album']);
                    $year = htmlspecialchars($row['year']);
                    $genre = htmlspecialchars($row['genre']);
                    $language = htmlspecialchars($row['language']);
                    $desc = htmlspecialchars($row['description']);
                    $musicPath = "uploads/music/" . $row['file_path'];
                    $coverPath = "uploads/covers/" . $row['image_path'];
            ?>
                    <div class="music-card">
                        <div class="music-card-img">
                            <img src="<?= $coverPath ?>" alt="<?= $title ?>">
                            <?php if (!empty($row['created_at']) && isNew($row['created_at'])): ?>
                                <div class="new-badge">NEW</div>
                            <?php endif; ?>
                            <div class="music-card-overlay">
                                <div class="play-icon-large">
                                    <i class="bi bi-play-fill"></i>
                                </div>
                            </div>
                        </div>
                        <div class="music-card-body">
                            <h5 class="music-card-title"><?= $title ?></h5>
                            <p class="music-card-artist">By <?= $artist ?></p>
                            <div class="music-card-meta">
                                <span><strong>Genre:</strong> <?= $genre ?> | <strong>Language:</strong> <?= $language ?></span>
                                <span><strong>Album:</strong> <?= $album ?> | <strong>Year:</strong> <?= $year ?></span>
                            </div>
                            <audio class="audio-player" controls>
                                <source src="<?= $musicPath ?>" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>
                            <div class="music-controls">
                                <button class="btn btn-sm review-trigger" data-bs-toggle="modal" data-bs-target="#reviewModal" data-music-id="<?= $row['music_id'] ?>" data-music-title="<?= $title ?>" style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.8), rgba(124, 58, 237, 0.8)); border: 1px solid rgba(236, 72, 153, 0.5); color: white; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.5rem; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <i class="bi bi-star-fill"></i> Rate
                                </button>
                            </div>
                            <div class="music-review-display mt-2" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 0.75rem;">
                                <div class="reviews-list" style="max-height: 150px; overflow-y: auto; font-size: 0.85rem;">
                                    <!-- Reviews will load here via JS -->
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                if ($hasFilters) {
                    echo "<div style='grid-column: 1 / -1; text-align: center; padding: 3rem; color: #94a3b8;'>";
                    echo "<i class='bi bi-music-note-list' style='font-size: 3rem; margin-bottom: 1rem; display: block;'></i>";
                    echo "<h3>No music found matching your search or filters</h3>";
                    echo "<p>Try different keywords or clear filters.</p>";
                    echo "</div>";
                } else {
                    echo "<div style='grid-column: 1 / -1; text-align: center; padding: 3rem; color: #94a3b8;'>";
                    echo "<i class='bi bi-music-note-beamed' style='font-size: 3rem; margin-bottom: 1rem; display: block;'></i>";
                    echo "<h3>No tracks yet</h3>";
                    echo "<p>Admin hasn't added any music yet — check back soon.</p>";
                    echo "</div>";
                }
            }
            ?>
        </div>
    </section>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Review Modal -->
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.95)); border: 1px solid rgba(124, 58, 237, 0.2);">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="reviewModalLabel" style="color: white;">
                        <i class="bi bi-chat-left-text"></i> Add Review for <span id="musicTitle"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="reviewForm">
                        <input type="hidden" id="musicId" name="music_id">
                        
                        <div class="mb-3">
                            <label class="form-label" style="color: #cbd5e1; font-weight: 600;">Rating (1-5 stars)</label>
                            <div class="rating-stars" style="font-size: 2rem; gap: 0.5rem; display: flex;">
                                <i class="bi bi-star-fill rating-star" data-rating="1" style="cursor: pointer; color: #7c3aed;"></i>
                                <i class="bi bi-star-fill rating-star" data-rating="2" style="cursor: pointer; color: #7c3aed;"></i>
                                <i class="bi bi-star-fill rating-star" data-rating="3" style="cursor: pointer; color: #7c3aed;"></i>
                                <i class="bi bi-star-fill rating-star" data-rating="4" style="cursor: pointer; color: #7c3aed;"></i>
                                <i class="bi bi-star-fill rating-star" data-rating="5" style="cursor: pointer; color: #7c3aed;"></i>
                            </div>
                            <input type="hidden" id="rating" name="rating" value="0">
                        </div>
                        
                        <div class="mb-3">
                            <label for="reviewText" class="form-label" style="color: #cbd5e1; font-weight: 600;">Your Review</label>
                            <textarea class="form-control" id="reviewText" name="review" rows="3" placeholder="Share your thoughts..." style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(124, 58, 237, 0.3); color: white;"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="submitReviewBtn">Submit Review</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Load reviews on page load
        function loadReviews(musicId, displayElement) {
            fetch(`get_reviews.php?type=music&id=${musicId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.total_reviews > 0) {
                        let reviewsHTML = `<div style="color: #cbd5e1;"><strong>${data.avg_rating} ★</strong> (${data.total_reviews} reviews)</div>`;
                        data.reviews.slice(0, 2).forEach(review => {
                            reviewsHTML += `<div style="color: #a0aec0; font-size: 0.8rem; margin-top: 0.5rem;">
                                <strong>${review.user_name}</strong>: ${review.rating}★ - ${review.review.substring(0, 50)}...
                            </div>`;
                        });
                        displayElement.innerHTML = reviewsHTML;
                    } else {
                        displayElement.innerHTML = '<div style="color: #64748b; font-size: 0.85rem;">No reviews yet. Be the first!</div>';
                    }
                })
                .catch(err => console.error('Error loading reviews:', err));
        }

        // Load all reviews on page load
        document.querySelectorAll('.reviews-list').forEach((el, idx) => {
            const card = el.closest('.music-card');
            const musicId = card.querySelector('.review-trigger').getAttribute('data-music-id');
            loadReviews(musicId, el);
        });

        // Star rating selection
        document.querySelectorAll('.rating-star').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                document.getElementById('rating').value = rating;
                document.querySelectorAll('.rating-star').forEach(s => {
                    s.style.color = s.getAttribute('data-rating') <= rating ? '#ec4899' : '#7c3aed';
                });
            });
        });

        // Review modal open handler
        document.getElementById('reviewModal').addEventListener('show.bs.modal', function(e) {
            const btn = e.relatedTarget;
            const musicId = btn.getAttribute('data-music-id');
            const musicTitle = btn.getAttribute('data-music-title');
            document.getElementById('musicId').value = musicId;
            document.getElementById('musicTitle').textContent = musicTitle;
            document.getElementById('rating').value = 0;
            document.getElementById('reviewText').value = '';
            document.querySelectorAll('.rating-star').forEach(s => s.style.color = '#7c3aed');
        });

        // Submit review
        document.getElementById('submitReviewBtn').addEventListener('click', function() {
            const rating = document.getElementById('rating').value;
            const review = document.getElementById('reviewText').value;
            const musicId = document.getElementById('musicId').value;
            const userId = <?php echo isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 'null'; ?>;

            if (!userId || userId === null) {
                alert('Please login to submit a review!');
                return;
            }
            if (rating == 0) {
                alert('Please select a rating!');
                return;
            }
            if (review.trim() === '') {
                alert('Please write a review!');
                return;
            }

            const formData = new FormData();
            formData.append('type', 'music');
            formData.append('content_id', musicId);
            formData.append('rating', rating);
            formData.append('review', review);

            fetch('add_review.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Review submitted successfully!');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
                    modal.hide();
                    // Reload reviews
                    document.querySelectorAll('.reviews-list').forEach((el, idx) => {
                        const card = el.closest('.music-card');
                        const mId = card.querySelector('.review-trigger').getAttribute('data-music-id');
                        if (mId == musicId) {
                            loadReviews(musicId, el);
                        }
                    });
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error submitting review');
            });
        });

        // Play button functionality
        document.querySelectorAll('.music-btn.play').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.music-card');
                const audio = card.querySelector('.audio-player');
                if (audio) {
                    if (audio.paused) {
                        audio.play();
                        this.innerHTML = '<i class="bi bi-pause-fill"></i> Pause';
                    } else {
                        audio.pause();
                        this.innerHTML = '<i class="bi bi-play-fill"></i> Play';
                    }
                }
            });
        });

        // Play icon click
        document.querySelectorAll('.play-icon-large').forEach(icon => {
            icon.addEventListener('click', function() {
                const card = this.closest('.music-card');
                const audio = card.querySelector('.audio-player');
                if (audio) {
                    audio.play();
                }
            });
        });
    </script>
</body>

</html>