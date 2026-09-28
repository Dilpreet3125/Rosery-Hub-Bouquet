<?php
require_once 'db.php';

header('Content-Type: application/json');

$product_id = $_GET['id'] ?? '';

if (empty($product_id)) {
    echo json_encode(['success' => false, 'message' => 'Product ID is missing']);
    exit;
}

// Fetch reviews for the product
$query = "SELECT r.*, u.name 
          FROM reviews r 
          JOIN users u ON r.user_id = u.user_id 
          WHERE r.product_id = ? 
          ORDER BY r.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $product_id);
$stmt->execute();
$result = $stmt->get_result();

$reviews = [];
while ($row = $result->fetch_assoc()) {
    $reviews[] = [
        'name' => $row['name'],
        'initial' => strtoupper(substr($row['name'], 0, 1)),
        'rating' => (int)$row['rating'],
        'text' => $row['review_text'],
        'date' => date('d M Y', strtotime($row['created_at']))
    ];
}

echo json_encode(['success' => true, 'reviews' => $reviews]);
?>
