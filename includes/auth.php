<?php
require_once 'config.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Login function using email
function login($email, $password) {
    global $conn;
    $email = mysqli_real_escape_string($conn, $email);
    
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Check password (supports both plain and hashed)
        if(password_verify($password, $user['password']) || $user['password'] === $password) {
            // Set session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
    }
    return false;
}

// Admin login function
function adminLogin($email, $password) {
    global $conn;
    $email = mysqli_real_escape_string($conn, $email);
    
    $query = "SELECT * FROM users WHERE email = '$email' AND role = 'admin'";
    $result = mysqli_query($conn, $query);
    
    if($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Check password (supports both plain and hashed)
        if(password_verify($password, $user['password']) || $user['password'] === $password) {
            // Set session
            $_SESSION['admin_id'] = $user['user_id'];
            $_SESSION['admin_email'] = $user['email'];
            $_SESSION['admin_name'] = $user['fullname'];
            $_SESSION['role'] = 'admin';
            return true;
        }
    }
    return false;
}

// Logout function
function logout() {
    session_unset();
    session_destroy();
}

// Redirect if not logged in
function requireLogin() {
    if(!isLoggedIn()) {
        header('Location: ../login.php');
        exit;
    }
}

// Redirect if not admin
function requireAdmin() {
    if(!isAdmin()) {
        header('Location: ../login.php');
        exit;
    }
}
?>
