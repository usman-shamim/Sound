<?php
session_start();
require_once 'includes/config.php';

// Redirect to dashboard if already logged in as admin, unless a forced login is requested
// Adding ?force=1 to the admin link will skip this auto-redirect so the login form is shown.
if(isset($_SESSION['admin_id']) && empty($_GET['force'])) {
    header('Location: admin-dashboard.php');
    exit;
}

$error = '';
$email = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if($email === '' || $password === '') {
        $error = 'Please provide both email and password.';
    } else {
        // Use prepared statement to avoid SQL injection
        $stmt = mysqli_prepare($conn, "SELECT user_id, email, fullname, password FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
        if($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $user_id, $user_email, $user_fullname, $user_password);
            if(mysqli_stmt_fetch($stmt)) {
                // Prioritize password_verify for hashed passwords
                $verified = false;
                if(!empty($user_password) && password_verify($password, $user_password)) {
                    $verified = true;
                } elseif($password === $user_password) {
                    // backward-compat plain-text admin password (demo only)
                    $verified = true;
                }

                if($verified) {
                    // Prevent session fixation
                    session_regenerate_id(true);
                    // set admin-specific keys
                    $_SESSION['admin_id'] = $user_id;
                    $_SESSION['admin_email'] = $user_email;
                    $_SESSION['admin_name'] = $user_fullname;
                    // also set the regular user keys so the UI shows correctly and behavior is consistent
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['fullname'] = $user_fullname;
                    $_SESSION['email'] = $user_email;
                    $_SESSION['role'] = 'admin';
                    mysqli_stmt_close($stmt);
                    header('Location: admin-dashboard.php');
                    exit;
                } else {
                    $error = 'Invalid password!';
                }
            } else {
                $error = 'Admin account not found!';
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Database error. Please try again later.';
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Login — SOUND Group</title>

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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .admin-container {
            width: 100%;
            max-width: 500px;
            padding: 1rem
        }

        .admin-card {
            background: rgba(30, 41, 59, .6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(124, 58, 237, .15);
            border-radius: 1.5rem;
            padding: 3rem 2.5rem;
            box-shadow: 0 10px 40px rgba(124, 58, 237, .15)
        }

        .admin-logo {
            text-align: center;
            margin-bottom: 2rem
        }

        .admin-logo i {
            font-size: 3rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text
        }

        .admin-card h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
            margin-bottom: .5rem;
            font-family: "Poppins", sans-serif;
            text-align: center;
            background: linear-gradient(135deg, #ffffff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text
        }

        .admin-card p {
            color: #cbd5e1;
            text-align: center;
            margin-bottom: 2rem;
            font-size: .95rem
        }

        .form-group {
            margin-bottom: 1.5rem
        }

        .form-label {
            color: #cbd5e1;
            font-weight: 600;
            margin-bottom: .5rem;
            display: block
        }

        .form-control {
            background: rgba(15, 23, 42, .6);
            border: 1.5px solid rgba(124, 58, 237, .3);
            color: white;
            padding: .85rem 1rem;
            border-radius: .5rem;
            transition: all .3s ease;
            font-size: .95rem
        }

        .form-control:focus {
            background: rgba(15, 23, 42, .8);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, .1)
        }

        .form-control::placeholder {
            color: #64748b
        }

        .btn-admin-login {
            width: 100%;
            padding: .85rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: 0;
            color: white;
            font-weight: 700;
            border-radius: .5rem;
            cursor: pointer;
            transition: all .3s ease;
            font-size: 1rem;
            margin-top: 1rem
        }

        .btn-admin-login:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, .3)
        }

        .error-msg {
            color: #ff6b6b;
            font-size: .85rem;
            margin-top: .25rem
        }

        .back-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #cbd5e1;
            font-size: .9rem
        }

        .back-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color .3s ease
        }

        .back-link a:hover {
            color: var(--secondary)
        }

        .admin-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: .25rem .75rem;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
            width: 100%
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
    <div class="admin-container">
        <div class="admin-card">
            <div class="admin-logo">
                <i class="bi bi-shield-lock"></i>
            </div>
            <div class="admin-badge">ADMIN PANEL</div>
            <h2>Administrator Login</h2>
            <p>Access the SOUND Group administration panel</p>

            <?php if(!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle"></i> <?= $error ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="admin-login.php">
                <div class="form-group">
                    <label class="form-label">Email <span style="color: #ff6b6b;">*</span></label>
                    <input type="email" class="form-control" name="email" placeholder="admin@gmail.com" value="<?= htmlspecialchars($email) ?>" required>
                    <small style="color: #64748b;"><i class="bi bi-info-circle"></i> Default: admin@gmail.com</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Password <span style="color: #ff6b6b;">*</span></label>
                    <input type="password" class="form-control" name="password" placeholder="Enter admin password" required>
                    <small style="color: #64748b;"><i class="bi bi-info-circle"></i> Default: 12345</small>
                </div>

                <button type="submit" class="btn-admin-login">
                    <i class="bi bi-box-arrow-in-right"></i> Login to Admin Panel
                </button>
            </form>

            <div class="back-link">
                <a href="index.php"><i class="bi bi-arrow-left"></i> Back to Website</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
