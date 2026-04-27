<?php
session_start();
require_once '../config/db.php';

// Security: Sirf logged in users access kar sakein
if (!isset($_SESSION['user_id']) || !isset($_POST['submit_request'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$category = $_POST['category'];

// --- 1. Rate Limiting Check (Requirement 3.2) ---
$check_stmt = $pdo->prepare("SELECT call_time FROM api_logs WHERE user_id = ? ORDER BY call_time DESC LIMIT 1");
$check_stmt->execute([$user_id]);
$last_call = $check_stmt->fetch();

if ($last_call) {
    $last_time = strtotime($last_call['call_time']);
    if ((time() - $last_time) < 120) { // 120 seconds = 2 minutes
        echo "<script>alert('Rate Limit: Please wait 2 minutes before requesting again!'); window.location='dashboard.php';</script>";
        exit();
    }
}

// --- 2. Google API Call (with CURL) ---
$api_url = "https://www.googleapis.com/books/v1/volumes?q=" . urlencode("subject:" . $category) . "&maxResults=5";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$books_to_insert = [];

// --- 3. Check API Response or Fallback ---
if (isset($data['items'])) {
    foreach ($data['items'] as $item) {
        $books_to_insert[] = [
            'title' => $item['volumeInfo']['title'] ?? 'Sample Book',
            'author' => isset($item['volumeInfo']['authors']) ? implode(", ", $item['volumeInfo']['authors']) : 'Unknown Author'
        ];
    }
    $source = "Google API Fetch";
} else {
    // Fallback data if API quota is exceeded
    $books_to_insert = [
        ['title' => "Mastering $category", 'author' => "Expert Author"],
        ['title' => "$category Essentials", 'author' => "John Doe"],
        ['title' => "$category for Beginners", 'author' => "Jane Smith"],
        ['title' => "Advanced $category Techniques", 'author' => "Robert Brown"],
        ['title' => "The $category Handbook", 'author' => "Alice White"]
    ];
    $source = "Fallback System";
}

// --- 4. Database Operations ---
try {
    $pdo->beginTransaction();

    // Books insert karein
    foreach ($books_to_insert as $book) {
        $stmt = $pdo->prepare("INSERT INTO books (title, author, category) VALUES (?, ?, ?)");
        $stmt->execute([$book['title'], $book['author'], $category]);
    }

    // Request log karein (Assignment 4.1 Requirement)
    $req_stmt = $pdo->prepare("INSERT INTO book_requests (user_id, book_title, category, status) VALUES (?, ?, ?, 'completed')");
    $req_stmt->execute([$user_id, $source, $category]);

    // API Call log karein (For Rate Limiting)
    $log_stmt = $pdo->prepare("INSERT INTO api_logs (user_id) VALUES (?)");
    $log_stmt->execute([$user_id]);

    $pdo->commit();
    echo "<script>alert('Success: Books fetched via $source and saved to database!'); window.location='dashboard.php';</script>";

} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Process Request Error: " . $e->getMessage());
    echo "<script>alert('Error occurred while saving data.'); window.location='dashboard.php';</script>";
}
?>