<?php
require_once 'db.php';

echo "<h2>Importing Amazon Reviews...</h2>";

$amazonReviews = [
    ['name' => 'Swati aher', 'rating' => 5, 'text' => 'So much better than expected! The flowers were fresh and the packaging was premium.', 'product' => 'peach'],
    ['name' => 'Priyanka', 'rating' => 5, 'text' => 'Love it! Amazing quality and fast delivery. Highly recommended.', 'product' => 'red'],
    ['name' => 'Shini n v', 'rating' => 5, 'text' => 'This is a beautiful bouquet. Perfect product for gifting.', 'product' => 'pink'],
    ['name' => 'Reshma', 'rating' => 5, 'text' => 'Perfect bouquet. This is perfect for home decor as well.', 'product' => 'peach'],
    ['name' => 'Artha Muk', 'rating' => 5, 'text' => 'I am extremely happy with my purchase. My special someone loved it!', 'product' => 'red']
];

foreach ($amazonReviews as $review) {
    $name = $review['name'];
    $userId = strtolower(str_replace(' ', '_', $name)) . '_amz';
    $email = $userId . '@amazon-user.com';
    $pass = password_hash('amazon123', PASSWORD_BCRYPT);
    $productSlug = $review['product'];
    $rating = $review['rating'];
    $text = $review['text'];

    // 1. Create or verify dummy user
    $checkUser = $conn->prepare("SELECT id FROM users WHERE user_id = ?");
    $checkUser->bind_param("s", $userId);
    $checkUser->execute();
    
    if ($checkUser->get_result()->num_rows === 0) {
        $stmtUser = $conn->prepare("INSERT INTO users (user_id, name, email, password_hash) VALUES (?, ?, ?, ?)");
        $stmtUser->bind_param("ssss", $userId, $name, $email, $pass);
        $stmtUser->execute();
        echo "Created user: $name<br>";
    }

    // 2. Insert Review for specific product
    $stmtReview = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)");
    $stmtReview->bind_param("ssis", $productSlug, $userId, $rating, $text);
    
    if ($stmtReview->execute()) {
        echo "Added review by $name for $productSlug<br>";
    } else {
        echo "Failed to add review for $name: " . $conn->error . "<br>";
    }
}

echo "<h3>Import Complete!</h3>";
?>
