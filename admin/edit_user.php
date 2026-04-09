<?php
// ensure session is started before checking session variables
if (session_status() === PHP_SESSION_NONE) session_start();
include('../includes/config.php');
include('../includes/auth.php');

/*
 * Admin edit user
 * - CSRF protection on form submission
 * - Email must be unique among users (checked on update)
 * - Logged-in admin cannot demote their own account via this page
 */
// Check if admin is logged in
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../login.php");
    exit;
}

// Ensure we have a CSRF token for forms
if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
    }
}

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get user data
$userQuery = "SELECT * FROM users WHERE user_id = $user_id";
$userResult = mysqli_query($conn, $userQuery);

if (!$userResult || mysqli_num_rows($userResult) === 0) {
    header("Location: manage_user.php");
    exit;
}

$user = mysqli_fetch_assoc($userResult);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $errorMsg = 'Invalid request (CSRF token mismatch).';
    } else {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    $role = mysqli_real_escape_string($conn, $_POST['role'] ?? 'user');

    // Email uniqueness check (exclude current user)
    $exists = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '$email' AND user_id != $user_id");
    if ($exists && mysqli_num_rows($exists) > 0) {
        $errorMsg = 'Email already in use by another account.';
    } else {
        // Prevent current admin from demoting themselves
        $current_user_id = $_SESSION['admin_id'] ?? $_SESSION['user_id'] ?? 0;
        if ($current_user_id == $user_id && $role !== 'admin') {
            $errorMsg = 'You cannot remove admin role from the account you are currently using. Use another admin to make this change.';
        } else {
            $updateQuery = "UPDATE users SET fullname = '$fullname', email = '$email', phone = '$phone', address = '$address', role = '$role' WHERE user_id = $user_id";

            if (mysqli_query($conn, $updateQuery)) {
        $successMsg = "User updated successfully!";
        // Refresh user data
        $userResult = mysqli_query($conn, $userQuery);
        $user = mysqli_fetch_assoc($userResult);
    } else {
        $errorMsg = "Error updating user: " . mysqli_error($conn);
    }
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
    <title>Edit User — Admin Dashboard</title>
    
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
        }
        
        .form-container {
            background: rgba(30, 41, 59, .6);
            border: 1px solid rgba(124, 58, 237, .2);
            border-radius: 1rem;
            padding: 2rem;
            max-width: 600px;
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
        
        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 0.75rem 1.5rem;
            margin-right: 0.5rem;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        .btn-secondary {
            background: rgba(124, 58, 237, .2);
            border: 1px solid rgba(124, 58, 237, .3);
            color: #cbd5e1;
            padding: 0.75rem 1.5rem;
        }
        
        .btn-secondary:hover {
            background: rgba(124, 58, 237, .3);
            color: #e2e8f0;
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
        
        /* footer styling centralized in ../includes/footer.php */
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index2.php">
                <i class="bi bi-music-note-beamed"></i> SOUND Admin
            </a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="manage_user.php">Back to Users</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container-fluid">
            <h1><i class="bi bi-person-check"></i> Edit User</h1>
            <p>Update user information and role</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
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

        <!-- Edit Form -->
        <div class="form-container">
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <div class="mb-3">
                    <label class="form-label">Full Name <span style="color: #ff6b6b;">*</span></label>
                    <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address <span style="color: #ff6b6b;">*</span></label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number <span style="color: #ff6b6b;">*</span></label>
                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address <span style="color: #ff6b6b;">*</span></label>
                    <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role <span style="color: #ff6b6b;">*</span></label>
                    <select name="role" class="form-control" required>
                        <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                        <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">User ID</label>
                    <input type="text" class="form-control" value="<?php echo $user['user_id']; ?>" disabled>
                    <small style="color: #94a3b8;">Joined: <?php echo date('M d, Y', strtotime($user['created_at'])); ?></small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Save Changes
                    </button>
                    <a href="manage_user.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
