<?php
require_once "includes/config.php";
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register — SOUND Group</title>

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
            flex-direction: column
        }

        .navbar {
            background: rgba(15, 23, 42, .95);
            border-bottom: 1px solid rgba(124, 58, 237, .1);
            padding: .75rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px)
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

        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0
        }

        .auth-card {
            background: rgba(30, 41, 59, .6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(124, 58, 237, .15);
            border-radius: 1.5rem;
            padding: 2.5rem;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 10px 40px rgba(124, 58, 237, .15)
        }

        .auth-card h2 {
            font-size: 2rem;
            font-weight: 800;
            color: white;
            margin-bottom: .5rem;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #ffffff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text
        }

        .auth-card p {
            color: #cbd5e1;
            margin-bottom: 1.5rem
        }

        .form-group {
            margin-bottom: 1.25rem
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
            padding: .75rem 1rem;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem
        }

        .form-row .form-group {
            margin-bottom: 0
        }

        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr
            }
        }

        .btn-register {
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

        .btn-register:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, .3)
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #cbd5e1
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color .3s ease
        }

        .auth-footer a:hover {
            color: var(--secondary)
        }

        .error-msg {
            color: #ff6b6b;
            font-size: .85rem;
            margin-top: .25rem
        }

        /* footer CSS removed — centralized in includes/footer.php */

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
                </div>
            </div>
        </div>
    </nav>
<?php
include "./includes/config.php";

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // ✅ secure hash
    $role = "user"; 

    $query = "INSERT INTO users (fullname, email, phone, address, password, role) 
              VALUES ('$fullname', '$email', '$phone', '$address', '$password', '$role')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!-- Registration Form -->
<div class="auth-container">
    <div class="auth-card">
        <h2><i class="bi bi-person-plus-fill"></i> Create Account</h2>
        <p>Join SOUND Group and start enjoying music & videos</p>

        <form method="POST" action="./register.php" onsubmit="return validateForm()">
            <div class="form-group">
                <label class="form-label">Full Name <span style="color: #ff6b6b;">*</span></label>
                <input type="text" class="form-control" name="fullname" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address <span style="color: #ff6b6b;">*</span></label>
                <input type="email" class="form-control" name="email" placeholder="Enter email address" required>
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number <span style="color: #ff6b6b;">*</span></label>
                <input type="tel" class="form-control" name="phone" placeholder="Enter phone number" required>
            </div>

            <div class="form-group">
                <label class="form-label">Address <span style="color: #ff6b6b;">*</span></label>
                <input type="text" class="form-control" name="address" placeholder="Enter your address" required>
            </div>

            <div class="form-group">
                <label class="form-label">Password <span style="color: #ff6b6b;">*</span></label>
                <input type="password" class="form-control" name="password" placeholder="Enter password" required>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password <span style="color: #ff6b6b;">*</span></label>
                <input type="password" class="form-control" name="confirmPassword" placeholder="Confirm password" required>
            </div>

            <button type="submit" class="btn-register" name="submit">
                <i class="bi bi-check-circle"></i> Create Account
            </button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</div>


    <?php include __DIR__ . '/includes/footer.php'; ?>

   


</body>

</html>