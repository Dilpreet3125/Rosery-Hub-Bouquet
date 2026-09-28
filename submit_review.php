<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] !== true) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to submit a review.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$product_id = $_POST['product_id'] ?? '';
$user_id = $_SESSION['userId'] ?? '';
$rating = (int)($_POST['rating'] ?? 0);
$review_text = trim($_POST['review_text'] ?? '');

if (empty($product_id) || empty($user_id) || $rating < 1 || $rating > 5 || empty($review_text)) {
    echo json_encode(['success' => false, 'message' => 'Please provide all details (rating and review).']);
    exit;
}

// Optional: check if product exists
$check_prod = $conn->prepare("SELECT id FROM products WHERE product_slug = ?");
$check_prod->bind_param("s", $product_id);
$check_prod->execute();
if ($check_prod->get_result()->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit;
}

// Insert review
$stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $product_id, $user_id, $rating, $review_text);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Review submitted successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save review. Error: ' . $conn->error]);
}
?>
