<?php
include('includes/config.php');

$type = isset($_GET['type']) ? $_GET['type'] : ''; // 'music' or 'video'
$content_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (empty($type) || empty($content_id)) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// Get reviews
if ($type === 'music') {
    // join using user_email which is stored in the reviews table
    $query = "SELECT mr.*, u.fullname, mr.user_email FROM music_reviews mr LEFT JOIN users u ON mr.user_email = u.email 
              WHERE mr.music_id = $content_id ORDER BY mr.created_at DESC LIMIT 10";
} else {
    $query = "SELECT vr.*, u.fullname, vr.user_email FROM video_reviews vr LEFT JOIN users u ON vr.user_email = u.email 
              WHERE vr.video_id = $content_id ORDER BY vr.created_at DESC LIMIT 10";
}

$result = mysqli_query($conn, $query);
$reviews = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $reviews[] = [
            // prefer fullname from users table, fallback to the stored user_email
            'user_name' => !empty($row['fullname']) ? $row['fullname'] : ($row['user_email'] ?? 'Anonymous'),
            'rating' => $row['rating'],
            'review' => $row['review'],
            'created_at' => date('M d, Y', strtotime($row['created_at']))
        ];
    }
}

// Get average rating
if ($type === 'music') {
    $ratingQuery = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM music_reviews WHERE music_id = $content_id";
} else {
    $ratingQuery = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM video_reviews WHERE video_id = $content_id";
}

$ratingResult = mysqli_query($conn, $ratingQuery);
$ratingData = mysqli_fetch_assoc($ratingResult);

echo json_encode([
    'success' => true,
    'reviews' => $reviews,
    'avg_rating' => round($ratingData['avg_rating'] ?? 0, 1),
    'total_reviews' => $ratingData['total_reviews'] ?? 0
]);
?>
