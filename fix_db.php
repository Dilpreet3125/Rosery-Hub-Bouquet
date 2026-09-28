<?php
require_once 'db.php';
$res = $conn->query("SHOW COLUMNS FROM orders LIKE 'payment_method'");
if ($res->num_rows == 0) {
    if ($conn->query("ALTER TABLE orders ADD payment_method VARCHAR(100) DEFAULT 'Cash on Delivery' AFTER total_amount")) {
        echo "Column added successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Column already exists.";
}
?>
