<?php
require_once "includes/config.php";
// Ensure session is started so we can show user info in navbar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// include auth helpers (defines isLoggedIn/isAdmin and sets session variables on login)
require_once __DIR__ . '/includes/auth.php';

// Get latest 5 music
$musicQuery = "SELECT * FROM music ORDER BY created_at DESC LIMIT 5";
$musicResult = mysqli_query($conn, $musicQuery);
$latestMusic = mysqli_fetch_all($musicResult, MYSQLI_ASSOC);

// Recent reviews (mix of music + video reviews) — show latest 6
$reviewsQuery = "(
    SELECT 'music' AS type, mr.review, mr.rating, mr.created_at, mr.user_email, IFNULL(u.fullname, mr.user_email) AS user_name, m.title AS content_title
    FROM music_reviews mr
    LEFT JOIN users u ON mr.user_email = u.email
    LEFT JOIN music m ON mr.music_id = m.music_id
) UNION ALL (
    SELECT 'video' AS type, vr.review, vr.rating, vr.created_at, vr.user_email, IFNULL(u.fullname, vr.user_email) AS user_name, v.title AS content_title
    FROM video_reviews vr
    LEFT JOIN users u ON vr.user_email = u.email
    LEFT JOIN videos v ON vr.video_id = v.video_id
) ORDER BY created_at DESC LIMIT 6";
$reviewsResult = mysqli_query($conn, $reviewsQuery);
$recentReviews = $reviewsResult ? mysqli_fetch_all($reviewsResult, MYSQLI_ASSOC) : [];

// Get latest 5 videos
$videoQuery = "SELECT * FROM videos ORDER BY created_at DESC LIMIT 5";
$videoResult = mysqli_query($conn, $videoQuery);
$latestVideos = mysqli_fetch_all($videoResult, MYSQLI_ASSOC);

// Popular artists (top contributors) — pick a recent image per artist if available
$popularArtistsQuery = "SELECT artist, SUBSTRING_INDEX(GROUP_CONCAT(image_path ORDER BY created_at DESC SEPARATOR ','), ',', 1) AS image_path, COUNT(*) as cnt FROM music WHERE image_path IS NOT NULL AND image_path != '' GROUP BY artist ORDER BY cnt DESC LIMIT 6";
$popularArtistsResult = mysqli_query($conn, $popularArtistsQuery);
$popularArtists = mysqli_fetch_all($popularArtistsResult, MYSQLI_ASSOC);

$popularChannelsQuery = "SELECT artist as channel, SUBSTRING_INDEX(GROUP_CONCAT(image_path ORDER BY created_at DESC SEPARATOR ','), ',', 1) AS image_path, COUNT(*) as cnt FROM videos WHERE image_path IS NOT NULL AND image_path != '' GROUP BY artist ORDER BY cnt DESC LIMIT 6";
$popularChannelsResult = mysqli_query($conn, $popularChannelsQuery);
$popularChannels = mysqli_fetch_all($popularChannelsResult, MYSQLI_ASSOC);

// Helper function to check if content is NEW (within 7 days)
function isNew($createdAt)
{
    $createdTime = strtotime($createdAt);
    $currentTime = time();
    $daysDiff = ($currentTime - $createdTime) / (60 * 60 * 24);
    return $daysDiff <= 7;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SOUND Group — Home</title>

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
            --gray-800: #1e293b
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        body {
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #0f172a 0, #1e1b4b 100%);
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

        .hero,
        .hero>*,
        .music-card-new,
        .video-card-new {
            position: relative
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            letter-spacing: -1px
        }

        .navbar-brand i {
            margin-right: .5rem
        }

        .navbar-nav .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            transition: .3s;
            position: relative
        }

        .navbar-nav .nav-link.active,
        .navbar-nav .nav-link:hover {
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
            transition: width .3s
        }

        .navbar-nav .nav-link.active::after,
        .navbar-nav .nav-link:hover::after {
            width: 100%
        }

        .navbar .btn {
            font-weight: 600;
            border-radius: .5rem;
            padding: .5rem 1.25rem;
            transition: .3s;
            font-size: .9rem
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem
        }

        .stat-card {
            border-radius: .9rem;
            padding: 1.25rem;
            text-align: center;
            box-shadow: 0 8px 30px rgba(2, 6, 23, .4);
            transition: transform .18s
        }

        .stat-card:hover {
            transform: translateY(-6px)
        }

        /* Colored variants for stat cards (restores hover colors) */
        .stat-card.stat-primary {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.12), rgba(124, 58, 237, 0.06));
            border: 1.5px solid rgba(124, 58, 237, 0.14);
        }

        .stat-card.stat-secondary {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.10), rgba(236, 72, 153, 0.04));
            border: 1.5px solid rgba(236, 72, 153, 0.12);
        }

        .stat-card.stat-accent {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.06), rgba(6, 182, 212, 0.03));
            border: 1.5px solid rgba(6, 182, 212, 0.08);
        }

        .stat-card.stat-green {
            background: linear-gradient(135deg, rgba(81, 207, 102, 0.06), rgba(81, 207, 102, 0.03));
            border: 1.5px solid rgba(81, 207, 102, 0.06);
        }

        .stat-card.stat-primary .stat-num {
            color: var(--primary);
        }

        .stat-card.stat-secondary .stat-num {
            color: var(--secondary);
        }

        .stat-card.stat-accent .stat-num {
            color: var(--accent);
        }

        .stat-card.stat-green .stat-num {
            color: #51cf66;
        }

        .stat-card:hover {
            box-shadow: 0 18px 50px rgba(2, 6, 23, 0.55);
        }

        .stat-card .stat-num {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: .25rem
        }

        .stat-card .stat-label {
            color: #94a3b8;
            font-size: .95rem
        }

        .why-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, .02), rgba(255, 255, 255, 0));
            border-radius: 1.25rem;
            padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, .04);
            box-shadow: 0 12px 40px rgba(2, 6, 23, .45)
        }

        .why-card h3 {
            font-size: 1.4rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: .75rem;
            color: #fff;
            /* ensure heading is visible on dark background */
        }

        .why-card .feature-item {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
            padding: .35rem 0
        }

        .why-card .icon {
            width: 46px;
            height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 1.1rem;
            color: #fff;
            box-shadow: 0 6px 18px rgba(2, 6, 23, .35)
        }

        .artist,
        .item,
        .play-btn,
        .row-item {
            align-items: center;
            display: flex;
            cursor: pointer
        }

        .why-card p {
            color: #9aa6b6;
            margin: 0;
            font-size: .95rem
        }

        .why-card h4 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff
        }

        .hero img {
            border-radius: 1.75rem;
            transform: translateY(-10px);
            box-shadow: 0 25px 80px rgba(2, 6, 23, .5)
        }

        .hero-title {
            font-size: 3.6rem;
            font-weight: 900;
            line-height: 1.03;
            background: linear-gradient(135deg, #7c3aed 0, #ec4899 50%, #06b6d4 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent
        }

        .hero-sub {
            font-size: 1.05rem;
            color: #cbd5e1;
            line-height: 1.8
        }

        .btn-hero-primary,
        .btn-hero-secondary {
            padding: .85rem 1.9rem;
            font-weight: 700;
            font-size: 1rem
        }

        .btn-hero-primary {
            border-radius: .85rem;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            border: none;
            box-shadow: 0 10px 30px rgba(124, 58, 237, .18);
            color: #fff
        }

        .btn-hero-secondary {
            border-radius: .85rem;
            background: rgba(236, 72, 153, .07);
            border: 2px solid rgba(236, 72, 153, .22);
            color: #cbd5e1
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: 0
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            box-shadow: 0 8px 20px rgba(124, 58, 237, .3)
        }

        .btn-outline-secondary {
            color: #94a3b8;
            border: 1.5px solid rgba(124, 58, 237, .3);
            transition: .3s
        }

        .btn-outline-secondary:hover {
            background: var(--primary);
            border-color: var(--primary)
        }

        .hero {
            background: linear-gradient(135deg, rgba(124, 58, 237, .15) 0, rgba(59, 130, 246, .08) 100%);
            border-radius: 1.5rem;
            padding: 4rem 2.5rem;
            margin: 3rem 0;
            border: 1px solid rgba(124, 58, 237, .2);
            overflow: hidden
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(124, 58, 237, .1) 0, transparent 70%);
            border-radius: 50%;
            animation: 6s ease-in-out infinite float
        }

        .hero>* {
            z-index: 1
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-20px)
            }
        }

        .hero h1 {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.1;
            background: linear-gradient(135deg, #fff, #cbd5e1);
            -webkit-background-clip: text;
            background-clip: text;
            margin-bottom: 1.5rem
        }

        .hero p {
            font-size: 1.1rem;
            color: #cbd5e1;
            margin-bottom: 2rem;
            line-height: 1.6;
            max-width: 500px
        }

        .hero img {
            animation: .8s ease-out slideUp;
            border: 1px solid rgba(124, 58, 237, .2)
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .three-col-area {
            padding: 3rem 0;
            overflow: hidden
        }

        .col-panel {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .15);
            padding: 1.25rem;
            border-radius: 1rem;
            transition: .3s
        }

        .artist,
        .avatar,
        .item,
        .row-item,
        .thumb {
            border-radius: .5rem;
            overflow: hidden;
            transition: .3s
        }

        .col-panel:hover {
            background: rgba(30, 41, 59, .8);
            border-color: rgba(124, 58, 237, .3);
            transform: translateY(-4px)
        }

        .section-heading p {
            color: var(--primary);
            font-size: .8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: .5rem
        }

        .section-heading h2 {
            font-size: 1.4rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #fff, var(--primary-light));
            -webkit-background-clip: text;
            background-clip: text
        }

        .col-panel .section-heading h3,
        .col-panel h3,
        .section-heading h3 {
            color: #fff !important;
            font-size: 1.05rem;
            font-weight: 800;
            margin-bottom: .6rem
        }

        .artist,
        .item,
        .row-item {
            padding: .6rem;
            border-bottom: 1px solid rgba(124, 58, 237, .1);
            margin-bottom: .4rem;
            gap: .8rem
        }

        .artist:hover,
        .channel-item:hover,
        .item:hover,
        .row-item:hover,
        .video-item:hover,
        .video-row-item:hover {
            background: rgba(124, 58, 237, .1);
            border-color: rgba(124, 58, 237, .2);
            transform: translateX(4px)
        }

        .artist:last-child,
        .channel-item:last-child,
        .item:last-child,
        .row-item:last-child,
        .video-item:last-child,
        .video-row-item:last-child {
            border-bottom: 0
        }

        .avatar,
        .thumb {
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            border: 1.5px solid rgba(124, 58, 237, .2)
        }

        .avatar,
        .channel-avatar {
            border-radius: 50%;
            border-color: rgba(236, 72, 153, .3)
        }

        .avatar:hover,
        .channel-avatar:hover,
        .thumb:hover,
        .video-thumb:hover {
            border-color: var(--primary);
            transform: scale(1.08)
        }

        .avatar img,
        .channel-avatar img,
        .thumb img,
        .video-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .hp-play {
            padding: .3rem .5rem;
            border-radius: .4rem;
            font-weight: 700
        }

        .channel-info,
        .info,
        .text {
            flex: 1;
            min-width: 0;
            overflow: hidden
        }

        .title {
            color: #fff;
            font-weight: 600;
            margin-bottom: .15rem;
            font-size: .85rem;
            overflow: hidden
        }

        .meta,
        .sub {
            color: #94a3b8;
            font-size: .75rem;
            margin: 0;
            overflow: hidden
        }

        .artist,
        .channel-item,
        .row-item,
        .video-row-item {
            margin-bottom: .4rem
        }

        .item .left {
            display: flex;
            gap: .75rem;
            flex: 1;
            align-items: center;
            min-width: 0
        }

        .row-item {
            justify-content: space-between;
            padding: .6rem;
            border: 0
        }

        .artist {
            padding: .4rem
        }

        .play-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 0;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            justify-content: center;
            transition: .3s;
            font-size: .8rem;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(124, 58, 237, .3)
        }

        .play-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(124, 58, 237, .5)
        }

        .play-btn:active {
            transform: scale(.95)
        }

        .new-hits audio {
            display: none
        }

        .channel-item,
        .video-item,
        .video-row-item {
            padding: .6rem;
            border-bottom: 1px solid rgba(124, 58, 237, .1);
            margin-bottom: .4rem;
            border-radius: .5rem;
            transition: .3s;
            display: flex;
            align-items: center;
            gap: .8rem;
            cursor: pointer;
            overflow: hidden
        }

        .channel-avatar,
        .video-thumb {
            width: 50px;
            height: 50px;
            border-radius: .5rem;
            overflow: hidden;
            flex-shrink: 0;
            border: 1.5px solid rgba(124, 58, 237, .2);
            transition: .3s;
            position: relative
        }

        .video-row-item {
            justify-content: space-between;
            padding: .6rem;
            border: 0
        }

        .new-badge {
            display: inline-block;
            background: linear-gradient(135deg, #ff6b6b, #ff8787);
            color: #fff;
            padding: .35rem .75rem;
            border-radius: .35rem;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            animation: 2s infinite badgePulse
        }

        @keyframes badgePulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1
            }

            50% {
                transform: scale(1.05);
                opacity: .9
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .btn {
            transition: .3s !important
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6d28d9, #5b21b6) !important;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(124, 58, 237, .4) !important
        }

        .btn-outline-secondary:hover {
            background: rgba(236, 72, 153, .2) !important;
            border-color: #ec4899 !important;
            color: #ec4899 !important;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(236, 72, 153, .2) !important
        }

        .new-badge-corner {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10
        }

        .channel-item {
            padding: .4rem
        }

        .channel-name,
        .channel-subs {
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis
        }

        .channel-name {
            color: #fff;
            font-weight: 600;
            font-size: .85rem
        }

        .channel-subs {
            color: #94a3b8;
            font-size: .75rem
        }

        .watch-btn {
            flex-shrink: 0
        }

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

        @media (max-width:991px) {
            .hero h1 {
                font-size: 2rem
            }

            .hero {
                padding: 2rem 1.5rem
            }
        }

        @media (max-width:576px) {
            .hero h1 {
                font-size: 1.6rem
            }

            .col-panel {
                padding: 1.25rem
            }

            .section-heading h2 {
                font-size: 1.2rem
            }
        }

        .review-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-top: 1rem
        }

        .review-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, .02), rgba(255, 255, 255, .01));
            padding: 1rem;
            border-radius: .85rem;
            border: 1px solid rgba(255, 255, 255, .03);
            box-shadow: 0 8px 30px rgba(2, 6, 23, .4);
            min-height: 140px;
            overflow: hidden
        }

        .review-card .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            font-weight: 700
        }

        .review-card .meta {
            color: #cbd5e1;
            font-size: .85rem;
            white-space: normal !important;
            display: -webkit-box;
            line-clamp: 3;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: calc(1.15rem * 3 * 1.4)
        }

        .review-card .rating {
            color: #ffb020;
            font-weight: 700
        }

        .review-card .content-title {
            color: #94a3b8;
            font-size: .85rem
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
                        <a class="nav-link active" href="index2.php">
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
                    <?php if ((isset($_SESSION['fullname']) && !empty($_SESSION['fullname'])) || (isset($_SESSION['admin_name']) && !empty($_SESSION['admin_name']))): ?>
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
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="container">
        <div class="hero d-flex flex-column flex-lg-row justify-content-between align-items-center gap-4">
            <div style="flex: 1;">
                <h1 style="font-size: 3.5rem; font-weight: 900; background: linear-gradient(135deg, #7c3aed 0%, #ec4899 50%, #06b6d4 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 1rem; animation: fadeInUp 0.8s ease-out;">Discover Your Sound</h1>
                <p style="font-size: 1.1rem; color: #cbd5e1; margin-bottom: 2rem; line-height: 1.8; animation: fadeInUp 1s ease-out 0.2s both;">Explore curated playlists, trending hits, and discover new artists. Rate your favorite songs and find music for every moment.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#latest-music" class="btn btn-primary" style="padding: 0.9rem 2rem; font-weight: 700; font-size: 1rem; border-radius: 0.75rem; background: linear-gradient(135deg, #7c3aed, #6d28d9); border: none; transition: all 0.3s ease; box-shadow: 0 10px 25px rgba(124, 58, 237, 0.3); animation: fadeInUp 1.2s ease-out 0.4s both;">
                        <i class="bi bi-play-fill"></i> Latest Music
                    </a>
                    <a href="#latest-videos" class="btn btn-outline-secondary" style="padding: 0.9rem 2rem; font-weight: 700; font-size: 1rem; border-radius: 0.75rem; background: rgba(236, 72, 153, 0.1); border: 2px solid rgba(236, 72, 153, 0.4); color: #cbd5e1; transition: all 0.3s ease; animation: fadeInUp 1.3s ease-out 0.5s both;">
                        <i class="bi bi-play-circle"></i> Latest Videos
                    </a>
                </div>
            </div>
            <div style="flex: 1;" class="text-center d-none d-lg-block position-relative">
                <div style="position: absolute; top: -50px; right: -50px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(124, 58, 237, 0.3), transparent); border-radius: 50%; filter: blur(40px);"></div>
                <div style="position: absolute; bottom: -30px; left: -30px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(236, 72, 153, 0.2), transparent); border-radius: 50%; filter: blur(40px);"></div>
                <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=500&auto=format&fit=crop"
                    class="rounded" style="border-radius: 1.5rem; max-width: 100%; height: auto;" alt="Music Hero">
            </div>
        </div>
    </section>
    <!-- About Us Section -->
    <section class="py-5" style="background: rgba(30, 41, 59, .4); border-top: 1px solid rgba(124, 58, 237, .1); border-bottom: 1px solid rgba(124, 58, 237, .1);">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Side - Text Content -->
                <div class="col-12 col-lg-6">
                    <div style="margin-bottom: 1.25rem;">
                        <p style="color: var(--primary); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">
                            <i class="bi bi-star-fill"></i> About SOUND Group
                        </p>
                        <h2 style="font-family: Poppins; font-size: 2.25rem; font-weight: 800; color: #fff; margin-bottom: 1rem; text-shadow: 0 6px 26px rgba(0,0,0,0.6);">
                            Your Ultimate Entertainment Destination
                        </h2>
                    </div>

                    <div style="color: #cbd5e1; line-height: 1.8; margin-bottom: 1.5rem;">
                        <p style="margin-bottom: 1rem;">
                            <strong style="color: white;">SOUND Group</strong> is a modern, dynamic entertainment platform dedicated to bringing the world's best music and videos right to your fingertips. Whether you're a casual listener or a passionate enthusiast, we've got everything you need to discover, share, and enjoy premium entertainment content.
                        </p>
                        <p style="margin-bottom: 1rem;">
                            Our platform supports content in both <strong style="color: white;">English and regional languages</strong>, ensuring that music lovers from all corners can connect and share their passion for entertainment.
                        </p>
                        <p style="margin-bottom: 0;">
                            With a user-friendly interface, advanced search capabilities, and a diverse collection of artists and creators, SOUND Group is more than just a streaming service—it's a community of music and video enthusiasts building something extraordinary together.
                        </p>
                    </div>

                    <!-- stats moved to full-width strip below -->
                </div>

                <!-- Right Side - Features -->
                <div class="col-12 col-lg-6">
                    <div class="why-card" style="height:100%; display:flex; flex-direction:column; justify-content:center;">
                        <h3><i class="bi bi-check-circle-fill" style="color: var(--primary);"></i> Why Choose SOUND?</h3>

                        <div style="margin-top:1rem; display:flex; flex-direction:column; gap:1rem;">
                            <div class="feature-item d-flex gap-3">
                                <div class="icon" style="background: linear-gradient(135deg,var(--primary), var(--primary-dark)); width:48px; height:48px; display:flex; align-items:center; justify-content:center; border-radius:8px;"><i class="bi bi-shield-check"></i></div>
                                <div>
                                    <h4>Secure &amp; Safe</h4>
                                    <p style="margin:0;">Your data is encrypted and protected with advanced security measures.</p>
                                </div>
                            </div>

                            <div class="feature-item d-flex gap-3">
                                <div class="icon" style="background: linear-gradient(135deg,var(--secondary), #c2185b); width:48px; height:48px; display:flex; align-items:center; justify-content:center; border-radius:8px;"><i class="bi bi-lightning-fill"></i></div>
                                <div>
                                    <h4>High Performance</h4>
                                    <p style="margin:0;">Lightning-fast streaming and instant search across millions of songs and videos.</p>
                                </div>
                            </div>

                            <div class="feature-item d-flex gap-3">
                                <div class="icon" style="background: linear-gradient(135deg,var(--accent), #06a9c0); width:48px; height:48px; display:flex; align-items:center; justify-content:center; border-radius:8px;"><i class="bi bi-translate"></i></div>
                                <div>
                                    <h4>Multi-Language Support</h4>
                                    <p style="margin:0;">Enjoy content in your preferred language — English, Hindi, and 13+ other languages.</p>
                                </div>
                            </div>

                            <div class="feature-item d-flex gap-3">
                                <div class="icon" style="background: linear-gradient(135deg,#51cf66, #2ebd4b); width:48px; height:48px; display:flex; align-items:center; justify-content:center; border-radius:8px;"><i class="bi bi-star-fill"></i></div>
                                <div>
                                    <h4>Community Ratings</h4>
                                    <p style="margin:0;">Rate and review content to help others discover great music and videos.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Full-width Stats Strip -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="stat-grid" style="display:grid; grid-template-columns: repeat(4,1fr); gap:1rem;">
                        <div class="stat-card stat-primary">
                            <div class="stat-num"><i class="bi bi-music-note-beamed"></i> 10,000+</div>
                            <div class="stat-label">Music Tracks</div>
                        </div>
                        <div class="stat-card stat-secondary">
                            <div class="stat-num"><i class="bi bi-play-btn-fill"></i> 5,000+</div>
                            <div class="stat-label">Video Clips</div>
                        </div>
                        <div class="stat-card stat-accent">
                            <div class="stat-num"><i class="bi bi-people"></i> 50,000+</div>
                            <div class="stat-label">Active Users</div>
                        </div>
                        <div class="stat-card stat-green">
                            <div class="stat-num"><i class="bi bi-globe"></i> 15+</div>
                            <div class="stat-label">Languages</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>





    <!-- Latest Media — music & videos shown in three-column lists (admin-managed) -->
    <section class="three-col-area my-5" id="home-media">
        <div class="container">
            <!-- MUSIC — three column list -->
            <div class="section-heading mb-4">
                <p>Entertainment</p>
                <h2><i class="bi bi-music-note-beamed"></i> Latest Music</h2>
            </div>
            <div class="row g-4 mb-5">
                <div class="col-12 col-lg-4">
                    <div class="col-panel weeks-list">
                        <div class="section-heading mb-3">
                            <p>Trending Now</p>
                            <h3 class="text-white">Top Tracks</h3>
                        </div>
                        <?php if (!empty($latestMusic)): ?>
                            <?php foreach ($latestMusic as $m): ?>
                                <div class="item d-flex align-items-center gap-3 py-2">
                                    <div class="thumb" style="width:64px;height:64px; border-radius:8px; overflow:hidden; flex-shrink:0; background:linear-gradient(135deg,rgba(124,58,237,0.08), rgba(236,72,153,0.06)); position:relative;">
                                        <?php if (!empty($m['image_path'])): ?>
                                            <img src="uploads/covers/<?php echo htmlspecialchars($m['image_path']); ?>" style="width:100%;height:100%;object-fit:cover;" alt="<?php echo htmlspecialchars($m['title']); ?>">
                                            <?php if (!empty($m['created_at']) && isNew($m['created_at'])): ?>
                                                <div class="new-badge" style="position:absolute; top:6px; left:6px;">NEW</div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);"><i class="bi bi-music-note-beamed"></i></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (!empty($m['file_path'])): ?>
                                            <button class="hp-play btn btn-sm btn-outline-light" data-src="uploads/music/<?php echo htmlspecialchars($m['file_path']); ?>" aria-label="Play <?php echo htmlspecialchars($m['title']); ?>"><i class="bi bi-play-fill"></i></button>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text">
                                        <p class="title" style="margin:0;font-weight:700;color:white;"><?php echo htmlspecialchars($m['title']); ?></p>
                                        <p class="sub" style="margin:0;color:#9aa6b6;font-size:.9rem;"><?php echo htmlspecialchars($m['artist']); ?> &middot; <?php echo htmlspecialchars($m['album'] ?? 'Single'); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="py-3 text-center text-muted">No tracks yet — admin will add them here.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="col-panel new-hits">
                        <div class="section-heading mb-3">
                            <p>New</p>
                            <h3>New Releases</h3>
                        </div>
                        <?php if (!empty($latestMusic)): ?>
                            <?php foreach ($latestMusic as $m): ?>
                                <div class="row-item d-flex align-items-center justify-content-between py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="thumb" style="width:56px;height:56px;border-radius:8px;overflow:hidden; position:relative;">
                                            <?php if (!empty($m['image_path'])): ?>
                                                <img src="uploads/covers/<?php echo htmlspecialchars($m['image_path']); ?>" style="width:100%;height:100%;object-fit:cover;" alt="<?php echo htmlspecialchars($m['title']); ?>">
                                                <!-- NEW badge intentionally removed for New Releases thumbnails -->
                                            <?php else: ?>
                                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);"><i class="bi bi-music-note-beamed"></i></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="info">
                                            <p style="margin:0;font-weight:700;color:white"><?php echo htmlspecialchars($m['title']); ?></p>
                                            <p style="margin:0;color:#9aa6b6;font-size:.85rem"><?php echo htmlspecialchars($m['artist']); ?></p>
                                        </div>
                                    </div>
                                    <div>
                                        <?php if (!empty($m['file_path'])): ?>
                                            <button class="play-btn hp-play btn btn-sm" data-src="uploads/music/<?php echo htmlspecialchars($m['file_path']); ?>" style="background:linear-gradient(135deg,var(--primary),var(--secondary));color:#fff;border-radius:50%;width:42px;height:42px;border:none;box-shadow:0 6px 18px rgba(0,0,0,0.4);" aria-label="Play"><i class="bi bi-play-fill"></i></button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="col-panel artists-list">
                        <div class="section-heading mb-3">
                            <p>Discover</p>
                            <h3>Popular Artists</h3>
                        </div>
                        <?php if (!empty($popularArtists)): ?>
                            <?php foreach ($popularArtists as $artist): ?>
                                <div class="artist d-flex align-items-center gap-3 py-2">
                                    <div class="avatar" style="width:56px;height:56px;border-radius:10px;overflow:hidden;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.7);">
                                        <?php if (!empty($artist['image_path'])): ?>
                                            <img src="uploads/covers/<?php echo htmlspecialchars($artist['image_path']); ?>" alt="<?php echo htmlspecialchars($artist['artist']); ?>" style="width:100%;height:100%;object-fit:cover;">
                                        <?php else: ?>
                                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,rgba(124,58,237,0.08),rgba(236,72,153,0.06));"><i class="bi bi-person-fill"></i></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="name" style="color:#fff;font-weight:700"><?php echo htmlspecialchars($artist['artist']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="py-3 text-center text-muted">No artists listed yet.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- VIDEOS — three column list -->
            <div class="section-heading mb-4">
                <p>Entertainment</p>
                <h2><i class="bi bi-play-circle"></i> Latest Videos</h2>
            </div>
            <div class="row g-4">
                <div class="col-12 col-lg-4">
                    <div class="col-panel trending-videos">
                        <div class="section-heading mb-3">
                            <p>Trending Now</p>
                            <h3>Top Videos</h3>
                        </div>
                        <?php if (!empty($latestVideos)): ?>
                            <?php foreach ($latestVideos as $v): ?>
                                <div class="video-item d-flex gap-3 py-2 align-items-center">
                                    <div class="video-thumb" style="width:64px;height:64px;border-radius:8px;overflow:hidden; position:relative;">
                                        <?php if (!empty($v['image_path'])): ?>
                                            <img src="uploads/covers/<?php echo htmlspecialchars($v['image_path']); ?>" style="width:100%;height:100%;object-fit:cover;" alt="<?php echo htmlspecialchars($v['title']); ?>">
                                            <?php if (!empty($v['created_at']) && isNew($v['created_at'])): ?>
                                                <div class="new-badge" style="position:absolute; top:6px; left:6px;">NEW</div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);"><i class="bi bi-play-btn-fill"></i></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ms-auto">
                                        <button class="btn btn-sm btn-outline-light" onclick="playVideo('<?php echo htmlspecialchars(addslashes($v['file_path'])); ?>')" aria-label="Watch <?php echo htmlspecialchars($v['title']); ?>"><i class="bi bi-play-fill"></i></button>
                                    </div>
                                    <div class="text">
                                        <p class="title" style="margin:0;font-weight:700;color:white"><?php echo htmlspecialchars($v['title']); ?></p>
                                        <p class="sub" style="margin:0;color:#9aa6b6;font-size:.9rem;"><?php echo htmlspecialchars($v['artist']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="py-3 text-center text-muted">No videos available yet.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="col-panel featured-videos">
                        <div class="section-heading mb-3">
                            <p>Featured</p>
                            <h3>New Releases</h3>
                        </div>
                        <?php if (!empty($latestVideos)): ?>
                            <?php foreach ($latestVideos as $v): ?>
                                <div class="video-row-item d-flex align-items-center justify-content-between py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="thumb" style="width:56px;height:56px;border-radius:8px;overflow:hidden;">
                                            <?php if (!empty($v['image_path'])): ?>
                                                <img src="uploads/covers/<?php echo htmlspecialchars($v['image_path']); ?>" style="width:100%;height:100%;object-fit:cover;" alt="<?php echo htmlspecialchars($v['title']); ?>">
                                            <?php else: ?>
                                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);"><i class="bi bi-play-btn-fill"></i></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="info">
                                            <p style="margin:0;font-weight:700;color:white"><?php echo htmlspecialchars($v['title']); ?></p>
                                            <p style="margin:0;color:#9aa6b6;font-size:.85rem"><?php echo htmlspecialchars($v['views'] ?? ''); ?> views</p>
                                        </div>
                                    </div>
                                    <div>
                                        <button class="play-btn btn btn-sm" onclick="playVideo('<?php echo htmlspecialchars(addslashes($v['file_path'])); ?>')" style="background:linear-gradient(135deg,var(--secondary),#c2185b);color:#fff;border-radius:50%;width:42px;height:42px;border:none;"> <i class="bi bi-play-fill"></i></button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="col-panel popular-channels">
                        <div class="section-heading mb-3">
                            <p>Follow</p>
                            <h3>Popular Channels</h3>
                        </div>
                        <?php if (!empty($popularChannels)): ?>
                            <?php foreach ($popularChannels as $ch): ?>
                                <div class="channel-item d-flex align-items-center gap-3 py-2">
                                    <div class="avatar" style="width:56px;height:56px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.7);">
                                        <?php if (!empty($ch['image_path'])): ?>
                                            <img src="uploads/covers/<?php echo htmlspecialchars($ch['image_path']); ?>" alt="<?php echo htmlspecialchars($ch['channel']); ?>" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                        <?php else: ?>
                                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,rgba(124,58,237,0.08),rgba(236,72,153,0.06));"><i class="bi bi-youtube"></i></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="channel-info" style="color:#fff;font-weight:700"><?php echo htmlspecialchars($ch['channel']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="py-3 text-center text-muted">No channels yet.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <?php if (!empty($recentReviews)): ?>
        <section class="my-5">
            <div class="container">
                <div class="section-heading mb-3">
                    <p>Community</p>
                    <h2><i class="bi bi-chat-left-dots"></i> User Reviews</h2>
                </div>

                <div class="review-cards">
                    <?php foreach ($recentReviews as $r): ?>
                        <div class="review-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="avatar"><?php echo htmlspecialchars(strtoupper(substr($r['user_name'] ?? 'U', 0, 1))); ?></div>
                                <div style="flex:1">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                                        <div style="font-weight:700;color:#fff"><?php echo htmlspecialchars($r['user_name'] ?? 'Anonymous'); ?></div>
                                        <div class="rating"><?php echo intval($r['rating'] ?? 0); ?>★</div>
                                    </div>
                                    <div class="content-title" style="margin-top:.25rem"><?php echo htmlspecialchars($r['content_title'] ?? ($r['type'] === 'music' ? 'Music' : 'Video')); ?> &middot; <small style="color:#94a3b8;"><?php echo htmlspecialchars(ucfirst($r['type'] ?? '')); ?></small></div>
                                    <div class="meta" style="margin-top:.5rem"><?php echo htmlspecialchars(mb_strimwidth($r['review'] ?? '', 0, 120, '...')); ?></div>
                                    <div class="meta" style="margin-top:.5rem;font-size:.8rem;color:#94a3b8;"><?php echo htmlspecialchars(date('M d, Y', strtotime($r['created_at'] ?? 'now'))); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- Shared hidden audio player used by homepage music play buttons -->
    <audio id="hpAudio" preload="none" style="display:none"></audio>

    <!-- Video modal (used for YouTube embeds or local video playback) -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <!-- iframe will be used for YouTube embeds -->
                        <iframe id="videoModalIframe" src="" allow="autoplay; encrypted-media" allowfullscreen style="display:block; border:0; width:100%; height:100%;"></iframe>
                        <!-- fallback html5 element for local files -->
                        <video id="videoModalVideo" controls style="display:none; width:100%; height:100%; background:#000;"></video>
                    </div>
                </div>
                <div class="modal-footer bg-transparent border-0 justify-content-start p-2">
                    <button type="button" class="btn btn-sm btn-outline-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Play video function
        function playVideo(videoPath) {
            // Normalize to absolute URL when possible
            let abs = videoPath;
            try {
                abs = new URL(videoPath, window.location.href).href;
            } catch (e) {
                /* leave as-is */
            }

            // Helper to extract YouTube ID
            function getYouTubeId(url) {
                // cover a few common formats
                const m = url.match(/(?:v=|\/embed\/|youtu\.be\/) ?([a-zA-Z0-9_-]{6,})/i);
                if (m && m[1]) return m[1];
                // fallback: search for v= query param
                try {
                    const u = new URL(url);
                    return u.searchParams.get('v');
                } catch (e) {
                    return null;
                }
            }

            const vid = getYouTubeId(abs);
            const modalEl = document.getElementById('videoModal');
            const iframe = document.getElementById('videoModalIframe');
            const html5 = document.getElementById('videoModalVideo');

            // Reset both
            if (iframe) iframe.src = '';
            if (html5) {
                html5.pause();
                html5.removeAttribute('src');
                html5.load && html5.load();
            }

            if (vid) {
                // Embed via iframe and autoplay
                const embed = 'https://www.youtube.com/embed/' + vid + '?rel=0&autoplay=1&playsinline=1';
                if (iframe) {
                    iframe.src = embed;
                    iframe.style.display = '';
                    html5.style.display = 'none';
                }
            } else {
                // local video file — use HTML5 <video>
                if (html5) {
                    html5.src = abs;
                    html5.style.display = '';
                    html5.play && html5.play().catch(() => {});
                    iframe.style.display = 'none';
                }
            }

            // show bootstrap modal
            if (modalEl) {
                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                // cleanup when modal hidden
                modalEl.addEventListener('hidden.bs.modal', function cleanup() {
                    if (iframe) iframe.src = '';
                    if (html5) {
                        html5.pause();
                        html5.removeAttribute('src');
                        html5.load && html5.load();
                    }
                    modalEl.removeEventListener('hidden.bs.modal', cleanup);
                });
            } else {
                // fallback - open in new tab
                window.open(abs, '_blank');
            }
        }

        // Simple play/pause behavior for New Hits play buttons
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.new-hits .play-btn');
            buttons.forEach(btn => {
                const container = btn.closest('.row-item');
                const audio = container ? container.querySelector('audio') : null;
                if (!audio) return;
                btn.addEventListener('click', () => {
                    // stop other audios
                    document.querySelectorAll('.new-hits audio').forEach(a => {
                        if (a !== audio) {
                            a.pause();
                            a.currentTime = 0;
                            const b = a.closest('.row-item')?.querySelector('.play-btn');
                            if (b) b.innerHTML = '<i class="bi bi-play-fill"></i>';
                        }
                    });
                    if (audio.paused) {
                        audio.play();
                        btn.innerHTML = '<i class="bi bi-pause-fill"></i>';
                    } else {
                        audio.pause();
                        btn.innerHTML = '<i class="bi bi-play-fill"></i>';
                    }
                    audio.onended = () => {
                        btn.innerHTML = '<i class="bi bi-play-fill"></i>';
                    };
                });
            });
        });

        // Homepage small play buttons (shared audio player)
        (function() {
            const hpAudio = document.getElementById('hpAudio');
            let currentBtn = null;

            function resetBtnIcons() {
                document.querySelectorAll('.hp-play').forEach(b => b.innerHTML = '<i class="bi bi-play-fill"></i>');
            }

            document.querySelectorAll('.hp-play').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const src = btn.dataset.src;
                    if (!src) return;

                    // make an absolute URL for reliable comparison
                    let absoluteSrc;
                    try {
                        absoluteSrc = new URL(src, window.location.href).href;
                    } catch (err) {
                        absoluteSrc = src;
                    }

                    // If same source and currently playing => pause/stop
                    if (hpAudio.src && hpAudio.src === absoluteSrc && !hpAudio.paused) {
                        hpAudio.pause();
                        hpAudio.currentTime = 0;
                        btn.innerHTML = '<i class="bi bi-play-fill"></i>';
                        currentBtn = null;
                        return;
                    }

                    // If same source but paused => resume
                    if (hpAudio.src && hpAudio.src === absoluteSrc && hpAudio.paused) {
                        // pause any other UI state just in case
                        resetBtnIcons();
                        hpAudio.play().then(() => {
                            btn.innerHTML = '<i class="bi bi-pause-fill"></i>';
                            currentBtn = btn;
                        }).catch(err => {
                            console.error('Home audio resume error', err);
                        });
                        return;
                    }

                    // otherwise play a fresh src
                    resetBtnIcons();
                    try {
                        hpAudio.src = absoluteSrc;
                        hpAudio.play().then(() => {
                            btn.innerHTML = '<i class="bi bi-pause-fill"></i>';
                            currentBtn = btn;
                        }).catch(err => {
                            console.error('Home audio play error', err);
                            alert('Unable to play preview — check file or browser policies.');
                        });
                    } catch (err) {
                        console.error(err);
                    }
                });
            });

            if (hpAudio) hpAudio.onended = function() {
                if (currentBtn) currentBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
            };
        })();
    </script>
</body>

</html>