<?php
// ensure session is started before checking session variables
if (session_status() === PHP_SESSION_NONE) session_start();
include('../includes/config.php');
include('../includes/auth.php');

/*
 * Admin user management
 * - Delete action: only deletes role='user' accounts (admins cannot be deleted)
 * - CSRF token required for delete POST requests
 */

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle user delete
if (isset($_POST['delete_user'])) {
    $user_id = intval($_POST['delete_user']);
    $token = $_POST['csrf_token'] ?? '';

    // CSRF check
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $errorMsg = "Invalid request (CSRF token mismatch).";
    } else {
        // double-check role before deleting — do not allow deleting admins
        $check = mysqli_query($conn, "SELECT role FROM users WHERE user_id = $user_id");
        $row = $check ? mysqli_fetch_assoc($check) : null;
        if ($row && $row['role'] === 'admin') {
            $errorMsg = "Cannot delete an admin user.";
        } else {
            $deleteQuery = "DELETE FROM users WHERE user_id = $user_id AND role = 'user'"; // Don't allow deleting admin
            if (mysqli_query($conn, $deleteQuery)) {
                $successMsg = "User deleted successfully!";
            } else {
                $errorMsg = "Error deleting user: " . mysqli_error($conn);
            }
        }
    }
}

// Ensure we have a CSRF token for forms (one-per-session)
if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        // fallback
        $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
    }
}

// Get all users (except current admin)
$usersQuery = "SELECT * FROM users ORDER BY created_at DESC";
$usersResult = mysqli_query($conn, $usersQuery);
$users = mysqli_fetch_all($usersResult, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users — Admin Dashboard</title>
    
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
        
        .table-container {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .2);
            border-radius: 1rem;
            padding: 1.5rem;
            overflow: auto;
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
        
        .badge-admin {
            background: rgba(236, 72, 153, .2);
            color: var(--secondary);
        }
        
        .badge-user {
            background: rgba(124, 58, 237, .2);
            color: var(--primary);
        }
        
        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
            margin: 0 0.25rem;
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
        
        .btn-primary {
            background: var(--primary);
            border: none;
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            color: white;
        }
        
        .sidebar {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .2);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .sidebar h4 {
            font-family: Poppins, sans-serif;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .sidebar a {
            display: block;
            padding: 0.75rem 1rem;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            transition: 0.3s;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: rgba(124, 58, 237, .2);
            color: var(--primary);
        }
        
        .stats-card {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .2);
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .stats-card h3 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stats-card p {
            color: #94a3b8;
            margin: 0;
            font-size: 0.9rem;
        }
        
        /* footer styling moved to ../includes/footer.php */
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
                        <a class="nav-link active" href="manage_user.php">Users</a>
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
            <h1><i class="bi bi-people-fill"></i> Manage Users</h1>
            <p>View and manage all registered users</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar">
                    <h4><i class="bi bi-speedometer2"></i> Quick Stats</h4>
                    <div class="stats-card">
                        <h3><?php echo count($users); ?></h3>
                        <p>Total Users</p>
                    </div>
                    <div class="stats-card">
                        <h3><?php echo count(array_filter($users, fn($u) => $u['role'] === 'admin')); ?></h3>
                        <p>Admins</p>
                    </div>
                    <div class="stats-card">
                        <h3><?php echo count(array_filter($users, fn($u) => $u['role'] === 'user')); ?></h3>
                        <p>Regular Users</p>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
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

                <!-- Users Table -->
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="bi bi-hash"></i> ID</th>
                                <th><i class="bi bi-person"></i> Name</th>
                                <th><i class="bi bi-envelope"></i> Email</th>
                                <th><i class="bi bi-telephone"></i> Phone</th>
                                <th><i class="bi bi-shield"></i> Role</th>
                                <th><i class="bi bi-calendar"></i> Joined</th>
                                <th><i class="bi bi-gear"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['user_id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($user['fullname']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                                <i class="bi <?php echo $user['role'] === 'admin' ? 'bi-star-fill' : 'bi-person-fill'; ?>"></i>
                                                <?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <a href="edit_user.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <?php if ($user['role'] === 'user'): ?>
                                                <form method="POST" action="" style="display: inline;">
                                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                                    <input type="hidden" name="delete_user" value="<?php echo $user['user_id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem; color: rgba(124, 58, 237, 0.5); display: block; margin-bottom: 0.5rem;"></i>
                                        No users found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
