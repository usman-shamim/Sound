<?php
session_start();
require_once 'includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard — SOUND Group</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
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

        .admin-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh
        }

        @media (max-width: 768px) {
            .admin-layout {
                grid-template-columns: 1fr
            }

            .sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                height: 100vh;
                z-index: 999;
                transition: left .3s ease
            }

            .sidebar.active {
                left: 0
            }
        }

        .sidebar {
            background: rgba(15, 23, 42, .95);
            border-right: 1px solid rgba(124, 58, 237, .1);
            padding: 1.5rem 0;
            backdrop-filter: blur(10px);
            overflow-y: auto
        }

        .sidebar-header {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid rgba(124, 58, 237, .1)
        }

        .sidebar-brand {
            font-weight: 800;
            font-size: 1.3rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: "Poppins", sans-serif;
            display: flex;
            align-items: center;
            gap: .5rem
        }

        .sidebar-nav {
            list-style: none;
            padding: 1rem 0
        }

        .sidebar-nav li {
            margin: 0
        }

        .sidebar-nav a {
            color: #cbd5e1;
            text-decoration: none;
            padding: .75rem 1.5rem;
            display: block;
            transition: all .3s ease;
            position: relative;
            font-weight: 500
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            color: var(--primary);
            background: rgba(124, 58, 237, .1)
        }

        .sidebar-nav a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, var(--primary), var(--secondary))
        }

        .main-content {
            padding: 2rem;
            overflow-y: auto
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: "Poppins", sans-serif
        }

        .top-actions {
            display: flex;
            gap: 1rem;
            align-items: center
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(124, 58, 237, .2);
            border: 1px solid rgba(124, 58, 237, .3);
            color: var(--primary);
            cursor: pointer;
            transition: all .3s ease;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .btn-icon:hover {
            background: rgba(124, 58, 237, .4);
            transform: scale(1.05)
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem
        }

        .stat-card {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .15);
            border-radius: 1rem;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            transition: all .3s ease
        }

        .stat-card:hover {
            background: rgba(30, 41, 59, .8);
            border-color: rgba(124, 58, 237, .3);
            transform: translateY(-4px)
        }

        .stat-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            width: 60px;
            height: 60px;
            background: rgba(124, 58, 237, .15);
            border-radius: .75rem;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .stat-label {
            color: #94a3b8;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: .25rem
        }

        .stat-value {
            color: white;
            font-size: 1.8rem;
            font-weight: 800;
            font-family: "Poppins", sans-serif
        }

        .admin-section {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .15);
            border-radius: 1rem;
            padding: 2rem;
            backdrop-filter: blur(10px);
            margin-bottom: 2rem
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            font-family: "Poppins", sans-serif
        }

        .section-title i {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 1rem
        }

        .form-label {
            color: #cbd5e1;
            font-weight: 600;
            margin-bottom: .5rem;
            display: block;
            font-size: .9rem
        }

        .form-control {
            background: rgba(15, 23, 42, .6);
            border: 1.5px solid rgba(124, 58, 237, .3);
            color: white;
            padding: .65rem .85rem;
            border-radius: .5rem;
            transition: all .3s ease;
            font-size: .9rem;
            font-family: inherit
        }

        .form-control:focus {
            background: rgba(15, 23, 42, .8);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, .1)
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem
        }

        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr
            }
        }

        .btn-action {
            padding: .65rem 1.5rem;
            border: 0;
            border-radius: .5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .3s ease;
            font-size: .9rem
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white
        }

        .btn-add:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, .3)
        }

        .btn-delete {
            background: #ff6b6b;
            color: white
        }

        .btn-delete:hover {
            background: #ff5252
        }

        .table-custom {
            color: white;
            border: 0
        }

        .table-custom thead th {
            border: 0;
            border-bottom: 2px solid rgba(124, 58, 237, .2);
            color: var(--primary);
            font-weight: 600;
            background: transparent
        }

        .table-custom tbody td {
            border-bottom: 1px solid rgba(124, 58, 237, .1);
            color: #cbd5e1;
            vertical-align: middle
        }

        .table-custom tbody tr:hover {
            background: rgba(124, 58, 237, .05)
        }

        .badge-status {
            padding: .35rem .75rem;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 600
        }

        .badge-active {
            background: rgba(81, 207, 102, .2);
            color: #51cf66
        }

        .badge-inactive {
            background: rgba(255, 107, 107, .2);
            color: #ff6b6b
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, .7);
            z-index: 1000;
            align-items: center;
            justify-content: center
        }

        .modal-overlay.active {
            display: flex
        }

        .modal-content {
            background: rgba(30, 41, 59, .95);
            border: 1px solid rgba(124, 58, 237, .15);
            border-radius: 1rem;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(124, 58, 237, .2)
        }

        .modal-header h3 {
            color: white;
            font-weight: 700;
            margin: 0;
            font-family: "Poppins", sans-serif
        }

        .modal-close {
            background: 0;
            border: 0;
            color: #94a3b8;
            font-size: 1.5rem;
            cursor: pointer;
            transition: color .3s ease
        }

        .modal-close:hover {
            color: white
        }

        .logout-btn {
            background: #ff6b6b;
            color: white;
            border: 0
        }

        .logout-btn:hover {
            background: #ff5252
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
    </style>
</head>

<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand">
                    <i class="bi bi-shield-check"></i>
                    <span>SOUND Admin</span>
                </div>
            </div>

            <ul class="sidebar-nav">
                <li><a href="admin-dashboard.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="admin/manage_music.php" class="nav-link" ><i class="bi bi-music-note-list"></i> Manage Music</a></li>
                <li><a href="admin/manage_video.php" class="nav-link" ><i class="bi bi-play-btn-fill"></i> Manage Videos</a></li>
                <li><a href="admin/manage_user.php" class="nav-link" ><i class="bi bi-people"></i> Manage Users</a></li>
                <li><a href="admin/categories.php" class="nav-link" ><i class="bi bi-tags"></i> Categories</a></li>
                <li style="margin-top: 2rem; border-top: 1px solid rgba(124, 58, 237, .1); padding-top: 1rem;">
                    <a href="logout.php" style="color: #ff6b6b;"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <h1 class="page-title">Admin Dashboard</h1>
                <div class="top-actions">
                    <button class="btn-icon" title="Menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <button class="btn-icon"  title="Notifications">
                        <i class="bi bi-bell"></i>
                    </button>
                </div>
            </div>

            <!-- Dashboard Section -->
            <div id="dashboard-section">
                <!-- Stats -->
                <div class="dashboard-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="color: var(--primary);">
                            <i class="bi bi-music-note-beamed"></i>
                        </div>
                        <div class="stat-label">Total Music</div>
                        <div class="stat-value">156</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="color: var(--secondary);">
                            <i class="bi bi-play-btn-fill"></i>
                        </div>
                        <div class="stat-label">Total Videos</div>
                        <div class="stat-value">89</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="color: var(--accent);">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-label">Total Users</div>
                        <div class="stat-value">342</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="color: #51cf66;">
                            <i class="bi bi-star"></i>
                        </div>
                        <div class="stat-label">Ratings</div>
                        <div class="stat-value">2,145</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-lightning"></i> Quick Actions
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                        <button class="btn-action btn-add" >
                            <i class="bi bi-plus-circle"></i> Add Music
                        </button>
                        <button class="btn-action btn-add" >
                            <i class="bi bi-plus-circle"></i> Add Video
                        </button>
                        <button class="btn-action btn-add" >
                            <i class="bi bi-plus-circle"></i> Add User
                        </button>
                        <button class="btn-action btn-add" >
                            <i class="bi bi-plus-circle"></i> Add Category
                        </button>
                    </div>
                </div>
            </div>

            <!-- Music Management Section -->
            <div id="music-section" style="display: none;">
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-music-note-beamed"></i> Add New Music
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Song Title</label>
                            <input type="text" class="form-control" placeholder="Enter song title">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Artist Name</label>
                            <input type="text" class="form-control" placeholder="Enter artist name">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Genre</label>
                            <select class="form-control">
                                <option>Select Genre</option>
                                <option>Pop</option>
                                <option>Rock</option>
                                <option>Hip-Hop</option>
                                <option>Electronic</option>
                                <option>R&B</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Year</label>
                            <input type="number" class="form-control" placeholder="2024">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Album</label>
                            <input type="text" class="form-control" placeholder="Album name">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Language</label>
                            <select class="form-control">
                                <option>English</option>
                                <option>Hindi</option>
                                <option>Spanish</option>
                                <option>French</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Music File</label>
                        <input type="file" class="form-control" accept=".mp3,.wav">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" placeholder="Enter description" style="min-height: 100px;"></textarea>
                    </div>

                    <button class="btn-action btn-add">
                        <i class="bi bi-upload"></i> Upload Music
                    </button>
                </div>

                <!-- Music List -->
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-list-ul"></i> All Music Files
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Artist</th>
                                    <th>Genre</th>
                                    <th>Year</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Midnight Dreams</td>
                                    <td>Sam Smith</td>
                                    <td>Electronic</td>
                                    <td>2024</td>
                                    <td><span class="badge-status badge-active">Active</span></td>
                                    <td>
                                        <button class="btn-action" style="background: #0ea5e9; color: white;">Edit</button>
                                        <button class="btn-action btn-delete">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Power Play Anthem</td>
                                    <td>Power Play</td>
                                    <td>Hip-Hop</td>
                                    <td>2024</td>
                                    <td><span class="badge-status badge-active">Active</span></td>
                                    <td>
                                        <button class="btn-action" style="background: #0ea5e9; color: white;">Edit</button>
                                        <button class="btn-action btn-delete">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Videos Management Section -->
            <div id="videos-section" style="display: none;">
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-play-btn-fill"></i> Add New Video
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Video Title</label>
                            <input type="text" class="form-control" placeholder="Enter video title">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Channel/Artist</label>
                            <input type="text" class="form-control" placeholder="Channel name">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select class="form-control">
                                <option>Music Video</option>
                                <option>Live Performance</option>
                                <option>Tutorial</option>
                                <option>Concert</option>
                                <option>Documentary</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Duration</label>
                            <input type="text" class="form-control" placeholder="MM:SS">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Video File</label>
                        <input type="file" class="form-control" accept=".mp4,.avi,.mov">
                    </div>

                    <button class="btn-action btn-add">
                        <i class="bi bi-upload"></i> Upload Video
                    </button>
                </div>

                <!-- Videos List -->
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-list-ul"></i> All Videos
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Channel</th>
                                    <th>Category</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Live Concert Performance</td>
                                    <td>Sam Smith</td>
                                    <td>Live Performance</td>
                                    <td>25:40</td>
                                    <td><span class="badge-status badge-active">Active</span></td>
                                    <td>
                                        <button class="btn-action" style="background: #0ea5e9; color: white;">Edit</button>
                                        <button class="btn-action btn-delete">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Categories Section -->
            <div id="categories-section" style="display: none;">
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-tags"></i> Create Category
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category Type</label>
                        <select class="form-control">
                            <option>Artist</option>
                            <option>Genre</option>
                            <option>Album</option>
                            <option>Year</option>
                            <option>Language</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" placeholder="Enter category name">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" placeholder="Category description"></textarea>
                    </div>

                    <button class="btn-action btn-add">
                        <i class="bi bi-plus-circle"></i> Create Category
                    </button>
                </div>

                <!-- Categories List -->
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-list-ul"></i> All Categories
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Items Count</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Artist</td>
                                    <td>Sam Smith</td>
                                    <td>45</td>
                                    <td>
                                        <button class="btn-action" style="background: #0ea5e9; color: white;">Edit</button>
                                        <button class="btn-action btn-delete">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Genre</td>
                                    <td>Pop</td>
                                    <td>234</td>
                                    <td>
                                        <button class="btn-action" style="background: #0ea5e9; color: white;">Edit</button>
                                        <button class="btn-action btn-delete">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Users Management Section -->
            <div id="users-section" style="display: none;">
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-person-plus"></i> Create New User
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" placeholder="First name">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" placeholder="Last name">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" placeholder="user@example.com">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" placeholder="Phone number">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <select class="form-control">
                                <option>User</option>
                                <option>Moderator</option>
                                <option>Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" placeholder="Set password">
                    </div>

                    <button class="btn-action btn-add">
                        <i class="bi bi-person-plus"></i> Create User
                    </button>
                </div>

                <!-- Users List -->
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-list-ul"></i> Registered Users
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Doe</td>
                                    <td>john@example.com</td>
                                    <td>+1234567890</td>
                                    <td>User</td>
                                    <td><span class="badge-status badge-active">Active</span></td>
                                    <td>
                                        <button class="btn-action" style="background: #0ea5e9; color: white;">Edit</button>
                                        <button class="btn-action btn-delete">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>jane@example.com</td>
                                    <td>+1987654321</td>
                                    <td>Moderator</td>
                                    <td><span class="badge-status badge-active">Active</span></td>
                                    <td>
                                        <button class="btn-action" style="background: #0ea5e9; color: white;">Edit</button>
                                        <button class="btn-action btn-delete">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div id="settings-section" style="display: none;">
                <div class="admin-section">
                    <div class="section-title">
                        <i class="bi bi-gear"></i> Website Settings
                    </div>

                    <div class="form-group">
                        <label class="form-label">Website Name</label>
                        <input type="text" class="form-control" value="SOUND Group">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Website URL</label>
                        <input type="text" class="form-control" value="https://soundgroup.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Admin Email</label>
                        <input type="email" class="form-control" value="admin@soundgroup.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Support Email</label>
                        <input type="email" class="form-control" value="support@soundgroup.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">About Us</label>
                        <textarea class="form-control" style="min-height: 120px;">SOUND Group is a modern entertainment platform...</textarea>
                    </div>

                    <button class="btn-action btn-add">
                        <i class="bi bi-check-circle"></i> Save Settings
                    </button>
                </div>
            </div>
        </div>
    </div>


</body>

</html>