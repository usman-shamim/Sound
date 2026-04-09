<?php
session_start();
include('includes/config.php');

if (!isset($_SESSION['email'])) {

    $_SESSION['email'] = isset($_POST['user_email']) ? $_POST['user_email'] : null;
    if (empty($_SESSION['email'])) {
        echo json_encode(['success' => false, 'message' => 'Please login first']);
        exit;
    }
}

// Get POST data
$type = isset($_POST['type']) ? $_POST['type'] : ''; // 'music' or 'video'
$content_id = isset($_POST['content_id']) ? intval($_POST['content_id']) : 0;
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
$review_text = isset($_POST['review']) ? $_POST['review'] : '';

$user_email = isset($_SESSION['email']) ? mysqli_real_escape_string($conn, $_SESSION['email']) : (isset($_POST['user_email']) ? mysqli_real_escape_string($conn, $_POST['user_email']) : '');

// Validate input
if (empty($type) || empty($content_id) || $rating < 1 || $rating > 5 || empty($review_text) || empty($user_email)) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// Check if user already reviewed this content
    // check by user_email (schema uses user_email)
    if ($type === 'music') {
        $checkQuery = "SELECT * FROM music_reviews WHERE music_id = $content_id AND user_email = '$user_email'";
    } else {
        $checkQuery = "SELECT * FROM video_reviews WHERE video_id = $content_id AND user_email = '$user_email'";
    }

$checkResult = mysqli_query($conn, $checkQuery);

if (mysqli_num_rows($checkResult) > 0) {
    // Update existing review
    $review_text = mysqli_real_escape_string($conn, $review_text);
    if ($type === 'music') {
        $updateQuery = "UPDATE music_reviews SET rating = $rating, review = '$review_text', created_at = NOW() WHERE music_id = $content_id AND user_email = '$user_email'";
    } else {
        $updateQuery = "UPDATE video_reviews SET rating = $rating, review = '$review_text', created_at = NOW() WHERE video_id = $content_id AND user_email = '$user_email'";
    }
    
    if (mysqli_query($conn, $updateQuery)) {
        echo json_encode(['success' => true, 'message' => 'Review updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating review: ' . mysqli_error($conn)]);
    }
} else {
    // Insert new review
    $review_text = mysqli_real_escape_string($conn, $review_text);
    
    // Get user display name (fullname) for UI (fallback to email)
    $userFullname = $user_email;
    $userQuery = "SELECT fullname FROM users WHERE email = '$user_email' LIMIT 1";
    $userResult = mysqli_query($conn, $userQuery);
    if ($userResult && mysqli_num_rows($userResult) > 0) {
        $userData = mysqli_fetch_assoc($userResult);
        if (!empty($userData['fullname'])) $userFullname = $userData['fullname'];
    }

    if ($type === 'music') {
        $insertQuery = "INSERT INTO music_reviews (music_id, user_email, rating, review, created_at) 
                        VALUES ($content_id, '$user_email', $rating, '$review_text', NOW())";
    } else {
        $insertQuery = "INSERT INTO video_reviews (video_id, user_email, rating, review, created_at) 
                        VALUES ($content_id, '$user_email', $rating, '$review_text', NOW())";
    }
    
    if (mysqli_query($conn, $insertQuery)) {
        echo json_encode(['success' => true, 'message' => 'Review added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding review: ' . mysqli_error($conn)]);
    }
}
?>
