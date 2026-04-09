<?php
// ensure session is started so auth checks work
if (session_status() == PHP_SESSION_NONE) session_start();
include('../includes/config.php');
include('../includes/auth.php');

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle category add
if (isset($_POST['add_category'])) {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name'] ?? '');
    $category_type = mysqli_real_escape_string($conn, $_POST['category_type'] ?? ''); // genre, language, year, artist, album

    if (!empty($category_name) && !empty($category_type)) {
        $insertQuery = "INSERT INTO categories (category_name, category_type, created_at) VALUES ('$category_name', '$category_type', NOW())";
        
        if (mysqli_query($conn, $insertQuery)) {
            $successMsg = "Category added successfully!";
        } else {
            $errorMsg = "Error adding category: " . mysqli_error($conn);
        }
    } else {
        $errorMsg = "Please fill all required fields!";
    }
}

// Handle category delete
if (isset($_POST['delete_category'])) {
    $category_id = intval($_POST['delete_category']);
    $deleteQuery = "DELETE FROM categories WHERE category_id = $category_id";
    
    if (mysqli_query($conn, $deleteQuery)) {
        $successMsg = "Category deleted successfully!";
    } else {
        $errorMsg = "Error deleting category: " . mysqli_error($conn);
    }
}

// Get all categories
$categoriesQuery = "SELECT * FROM categories ORDER BY category_type, category_name ASC";
$categoriesResult = mysqli_query($conn, $categoriesQuery);
$categories = mysqli_fetch_all($categoriesResult, MYSQLI_ASSOC);

// Group categories by type
$categoriesByType = [];
foreach ($categories as $cat) {
    if (!isset($categoriesByType[$cat['category_type']])) {
        $categoriesByType[$cat['category_type']] = [];
    }
    $categoriesByType[$cat['category_type']][] = $cat;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories — Admin Dashboard</title>
    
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
            --secondary: #ec4899;
            --dark: #0f172a;
            --gray-800: #1e293b;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: Inter, -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #e2e8f0;
            min-height: 100vh;
            padding-top: 80px;
        }
        
        .navbar {
            background: rgba(15, 23, 42, .95);
            border-bottom: 1px solid rgba(124, 58, 237, .1);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: Poppins, sans-serif;
        }
        
        .nav-link {
            color: #cbd5e1 !important;
            transition: 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
        }
        
        .page-header {
            background: rgba(124, 58, 237, 0.1);
            border-bottom: 1px solid rgba(124, 58, 237, .2);
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-family: Poppins, sans-serif;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .form-container {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .2);
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .form-label {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .form-control {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .2);
            color: #cbd5e1;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .form-control:focus {
            background: rgba(30, 41, 59, .8);
            border-color: var(--primary);
            color: #e2e8f0;
            box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, .25);
        }
        
        .table-container {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .2);
            border-radius: 1rem;
            padding: 1.5rem;
            overflow: auto;
            margin-bottom: 2rem;
        }
        
        .table {
            color: #cbd5e1;
            margin-bottom: 0;
        }
        
        .table thead {
            border-bottom: 2px solid rgba(124, 58, 237, .3);
        }
        
        .table thead th {
            color: var(--primary);
            font-weight: 700;
            background: transparent;
            border: none;
            padding: 1rem 0.75rem;
        }
        
        .table tbody td {
            padding: 0.75rem;
            border: none;
            border-bottom: 1px solid rgba(124, 58, 237, .1);
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background: rgba(124, 58, 237, .1);
        }
        
        .badge {
            padding: 0.5rem 0.75rem;
            border-radius: 0.25rem;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        .badge-genre {
            background: rgba(124, 58, 237, .2);
            color: var(--primary);
        }
        
        .badge-language {
            background: rgba(6, 182, 212, .2);
            color: #06b6d4;
        }
        
        .badge-year {
            background: rgba(236, 72, 153, .2);
            color: var(--secondary);
        }
        
        .badge-artist {
            background: rgba(34, 197, 94, .2);
            color: #22c55e;
        }
        
        .badge-album {
            background: rgba(168, 85, 247, .2);
            color: #a855f7;
        }
        
        .btn-primary {
            background: var(--primary);
            border: none;
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc3545 !important;
        }
        
        .alert {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .2);
            color: #e2e8f0;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            border-color: rgba(16, 185, 129, .3) !important;
            background: rgba(16, 185, 129, .1) !important;
            color: #10b981;
        }
        
        .alert-danger {
            border-color: rgba(239, 68, 68, .3) !important;
            background: rgba(239, 68, 68, .1) !important;
            color: #ef4444;
        }
        
        .category-section {
            margin-bottom: 2rem;
        }
        
        .category-section h3 {
            font-family: Poppins, sans-serif;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(124, 58, 237, .2);
        }
        
        /* footer styles removed — centralized in ../includes/footer.php */
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index2.php">
                <i class="bi bi-music-note-beamed"></i> SOUND Admin
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list" style="color: white;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../admin-dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_music.php">Music</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_video.php">Videos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_user.php">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container-fluid">
            <h1><i class="bi bi-tags-fill"></i> Manage Categories</h1>
            <p>Organize content by Genre, Language, Year, Artist, and Album</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container-fluid">
        <!-- Alert Messages -->
        <?php if (isset($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo $successMsg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?php echo $errorMsg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add Category Form -->
        <div class="form-container">
            <h2 style="font-family: Poppins; font-weight: 700; margin-bottom: 1.5rem; color: #e2e8f0;">
                <i class="bi bi-plus-circle"></i> Add New Category
            </h2>
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Category Name <span style="color: #ff6b6b;">*</span></label>
                        <input type="text" name="category_name" class="form-control" placeholder="e.g., Pop, English, 2024, Michael Jackson" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category Type <span style="color: #ff6b6b;">*</span></label>
                        <select name="category_type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="genre">Genre (Pop, Rock, Jazz, etc.)</option>
                            <option value="language">Language (English, Hindi, Urdu, etc.)</option>
                            <option value="year">Year (2020, 2021, 2022, etc.)</option>
                            <option value="artist">Artist (Artist Names)</option>
                            <option value="album">Album (Album Names)</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="add_category" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Category
                </button>
            </form>
        </div>

        <!-- Categories by Type -->
        <?php if (!empty($categoriesByType)): ?>
            <?php foreach (['genre' => 'Genres', 'language' => 'Languages', 'year' => 'Years', 'artist' => 'Artists', 'album' => 'Albums'] as $type => $label): ?>
                <?php if (isset($categoriesByType[$type]) && !empty($categoriesByType[$type])): ?>
                    <div class="category-section">
                        <h3>
                            <i class="bi bi-collection"></i> <?php echo $label; ?>
                            <span style="font-size: 0.9rem; color: #94a3b8;">
                                (<?php echo count($categoriesByType[$type]); ?>)
                            </span>
                        </h3>
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th><i class="bi bi-hash"></i> ID</th>
                                        <th><i class="bi bi-tag"></i> Name</th>
                                        <th><i class="bi bi-info-circle"></i> Type</th>
                                        <th><i class="bi bi-calendar"></i> Added</th>
                                        <th><i class="bi bi-gear"></i> Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categoriesByType[$type] as $category): ?>
                                        <tr>
                                            <td><?php echo $category['category_id']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($category['category_name']); ?></strong></td>
                                            <td>
                                                <span class="badge badge-<?php echo $category['category_type']; ?>">
                                                    <?php echo ucfirst($category['category_type']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($category['created_at'])); ?></td>
                                            <td>
                                                <form method="POST" action="" style="display: inline;">
                                                    <input type="hidden" name="delete_category" value="<?php echo $category['category_id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="table-container text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; color: rgba(124, 58, 237, 0.5); margin-bottom: 1rem; display: block;"></i>
                <p style="color: #94a3b8;">No categories added yet. Add your first category above!</p>
            </div>
        <?php endif; ?>

        <!-- Quick Info -->
        <div style="background: rgba(124, 58, 237, 0.1); border: 1px solid rgba(124, 58, 237, .2); border-radius: 1rem; padding: 1.5rem; margin: 2rem 0;">
            <h4 style="color: var(--primary); font-weight: 700; margin-bottom: 1rem;">
                <i class="bi bi-info-circle"></i> How to Use Categories
            </h4>
            <ul style="color: #cbd5e1; list-style: none; padding: 0;">
                <li style="margin-bottom: 0.5rem;">
                    <i class="bi bi-check2" style="color: #10b981;"></i> <strong>Genres:</strong> Add music genres like Pop, Rock, Jazz, Classical, etc.
                </li>
                <li style="margin-bottom: 0.5rem;">
                    <i class="bi bi-check2" style="color: #10b981;"></i> <strong>Languages:</strong> Add languages like English, Hindi, Urdu, Punjabi, etc.
                </li>
                <li style="margin-bottom: 0.5rem;">
                    <i class="bi bi-check2" style="color: #10b981;"></i> <strong>Years:</strong> Add release years like 2020, 2021, 2022, etc.
                </li>
                <li style="margin-bottom: 0.5rem;">
                    <i class="bi bi-check2" style="color: #10b981;"></i> <strong>Artists:</strong> Add popular artist names for easier browsing
                </li>
                <li>
                    <i class="bi bi-check2" style="color: #10b981;"></i> <strong>Albums:</strong> Add album names to organize music
                </li>
            </ul>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
