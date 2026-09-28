<?php
session_start();
require_once 'db.php';

// Prevent access if not logged in
if (!isset($_SESSION['isLoggedIn']) || !$_SESSION['isLoggedIn']) {
    header('Location: login.php?redirect=' . urlencode('profile.php'));
    exit();
}

$userId = $_SESSION['userId'] ?? '';

// Fetch User Details
$userStmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$userStmt->bind_param("s", $userId);
$userStmt->execute();
$userObj = $userStmt->get_result()->fetch_assoc();

if (!$userObj) {
    // Edge case if session exists but user not in DB
    $userObj = ['name' => 'User', 'email' => 'Not Available', 'phone' => 'Not Provided'];
}

// Fetch Saved Addresses
$addrStmt = $conn->prepare("SELECT * FROM saved_addresses WHERE user_id = ? ORDER BY id DESC");
$addrStmt->bind_param("s", $userId);
$addrStmt->execute();
$rawAddresses = $addrStmt->get_result()->fetch_all(MYSQLI_ASSOC);

// De-duplicate addresses based on physical details
$uniqueAddresses = [];
foreach ($rawAddresses as $addr) {
    $key = strtolower(trim($addr['recipient_name'] . '|' . $addr['house_apartment'] . '|' . $addr['street_address'] . '|' . $addr['city'] . '|' . $addr['pincode']));
    if (!isset($uniqueAddresses[$key])) {
        $uniqueAddresses[$key] = $addr;
    }
}
$addresses = array_values($uniqueAddresses);

// Fetch Order History
$orderStmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$orderStmt->bind_param("s", $userId);
$orderStmt->execute();
$orders = $orderStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$productsArray = json_decode(getProductsJson($conn), true) ?: [];
$view = $_GET['view'] ?? 'profile';

// Handle Order Deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_order') {
    $deleteId = $_POST['order_id'] ?? 0;
    if ($deleteId > 0) {
        $delStmt = $conn->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
        $delStmt->bind_param("is", $deleteId, $userId);
        if ($delStmt->execute()) {
            $_SESSION['delete_success'] = "Order #".str_pad($deleteId, 5, '0', STR_PAD_LEFT)." has been deleted permanently from your history.";
            header("Location: profile.php?view=orders");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile - Rosery Hub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script>
        window.userSession = <?= json_encode([
            'isLoggedIn' => $_SESSION['isLoggedIn'] ?? false,
            'userName' => $_SESSION['userName'] ?? 'User',
            'userEmail' => $_SESSION['userEmail'] ?? '',
            'userId' => $_SESSION['userId'] ?? '',
            'userPhone' => $_SESSION['userPhone'] ?? ''
        ]) ?>;
    </script>
    <script src="common.js"></script>
    <style>
        .profile-layout {
            max-width: 1000px;
            margin: 50px auto;
            display: flex;
            gap: 30px;
            padding: 0 20px;
        }

        .profile-sidebar {
            flex: 0.3;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            height: fit-content;
        }

        .profile-avatar-large {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ff5c8a, #ff9a9e);
            color: #fff;
            font-size: 36px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
            text-transform: uppercase;
        }

        .profile-sidebar h3 {
            text-align: center;
            color: #333;
            margin-bottom: 5px;
            font-size: 20px;
        }

        .profile-sidebar p {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .profile-nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .profile-nav-list li {
            margin-bottom: 15px;
        }

        .profile-nav-list a {
            text-decoration: none;
            color: #444;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .profile-nav-list a:hover,
        .profile-nav-list a.active {
            color: #ff5c8a;
        }

        .profile-content {
            flex: 0.7;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .profile-card h2 {
            font-size: 22px;
            color: #222;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ffedf2;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pd-row {
            display: flex;
            margin-bottom: 20px;
            align-items: center;
        }

        .pd-label {
            width: 150px;
            font-weight: 600;
            color: #555;
            font-size: 15px;
        }

        .pd-value {
            color: #111;
            font-size: 16px;
        }

        .addresses-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .address-box {
            border: 1px solid #eaeaea;
            border-radius: 8px;
            padding: 20px;
            background: #fff;
            transition: 0.3s;
            position: relative;
        }

        .address-box:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.06);
            border-color: #ffd1dc;
        }

        .address-tag {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ffedf2;
            color: #ff5c8a;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .address-box h4 {
            margin: 0 0 10px 0;
            color: #222;
            font-size: 16px;
            padding-right: 50px;
        }

        .address-box p {
            margin: 0 0 5px 0;
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }

        .address-box .phone {
            margin-top: 10px;
            font-weight: 600;
            color: #444;
        }

        .no-address {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            background: #fdfdfd;
            border: 1px dashed #ccc;
            border-radius: 8px;
            color: #888;
        }

        @media (max-width: 800px) {
            .profile-layout {
                flex-direction: column;
            }
            .addresses-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body style="background: url('images/bb.jpg') no-repeat center center fixed; background-size: cover;">

    <!-- STICKY NAVBAR -->
    <header class="premium-header" id="mainHeader">
        <nav class="main-nav">
            <div class="mobile-toggle" onclick="toggleMobileMenu()">
                <i class="fa fa-bars"></i>
            </div>
            <div class="nav-left">
                <a href="index.php" class="brand-logo-nav">Rosery<span>Hub</span></a>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.php">Collection</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="nav-right">
                <a href="#" id="authLink" class="nav-action-link active"><ion-icon name="person-circle-outline"></ion-icon></a>
                <a href="#" onclick="toggleWishlistModal(event)" class="nav-action-link"><ion-icon name="heart-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link"><ion-icon name="cart-outline"></ion-icon><span class="cart-badge hidden" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>

    <div class="profile-layout">
        <!-- SIDEBAR -->
        <div class="profile-sidebar">
            <div class="profile-avatar-large">
                <?php echo strtoupper(substr($userObj['name'], 0, 1)); ?>
            </div>
            <h3><?php echo htmlspecialchars($userObj['name']); ?></h3>
            <p><?php echo htmlspecialchars($userObj['email']); ?></p>

            <ul class="profile-nav-list">
                <li><a href="profile.php" class="<?php echo $view === 'profile' ? 'active' : ''; ?>"><ion-icon name="person"></ion-icon> My Profile</a></li>
                <li><a href="profile.php?view=orders" class="<?php echo $view === 'orders' ? 'active' : ''; ?>"><ion-icon name="cube"></ion-icon> My Orders</a></li>
                <li><a href="cart.php"><ion-icon name="cart"></ion-icon> My Cart</a></li>
                <li><a href="wishlist.php" onclick="toggleWishlistModal(event); return false;"><ion-icon name="heart"></ion-icon> My Wishlist</a></li>
                <li><a href="#" onclick="logout(); return false;"><ion-icon name="log-out"></ion-icon> Logout</a></li>
            </ul>
        </div>

        <!-- MAIN CONTENT -->
        <div class="profile-content">
            <?php if ($view === 'profile'): ?>
                <!-- Details Card -->
                <div class="profile-card">
                    <h2><ion-icon name="document-text" style="color: #ff5c8a;"></ion-icon> Personal Information</h2>
                    <div class="pd-row">
                        <div class="pd-label">Full Name</div>
                        <div class="pd-value"><?php echo htmlspecialchars($userObj['name']); ?></div>
                    </div>
                    <div class="pd-row">
                        <div class="pd-label">Email Address</div>
                        <div class="pd-value"><?php echo htmlspecialchars($userObj['email']); ?></div>
                    </div>
                    <div class="pd-row">
                        <div class="pd-label">Phone Number</div>
                        <div class="pd-value"><?php echo htmlspecialchars($userObj['phone']) ?: 'Not Provided'; ?></div>
                    </div>
                </div>

                <!-- Addresses Card -->
                <div class="profile-card">
                    <h2><ion-icon name="location" style="color: #ff5c8a;"></ion-icon> Saved Delivery Addresses</h2>
                    <div class="addresses-grid">
                        <?php if (empty($addresses)): ?>
                            <div class="no-address">
                                <ion-icon name="home-outline" style="font-size: 40px; color: #ddd;"></ion-icon>
                                <p style="margin-top: 10px;">No saved addresses yet. Addresses are saved when you checkout.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($addresses as $addr): ?>
                                <div class="address-box">
                                    <?php if ($addr['address_type']): ?>
                                        <div class="address-tag"><?php echo htmlspecialchars($addr['address_type']); ?></div>
                                    <?php endif; ?>
                                    
                                    <h4><?php echo htmlspecialchars($addr['recipient_name']); ?></h4>
                                    <p><?php echo htmlspecialchars($addr['house_apartment']) . ', ' . htmlspecialchars($addr['street_address']); ?></p>
                                    <p><?php echo htmlspecialchars($addr['city']) . ', ' . htmlspecialchars($addr['state']) . ' - ' . htmlspecialchars($addr['pincode']); ?></p>
                                    <div class="phone">📞 +91 <?php echo htmlspecialchars($addr['phone']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php elseif ($view === 'orders'): ?>
                <!-- Order History Card -->
                <div class="profile-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 10px; border-bottom: 2px solid #ffedf2;">
                        <h2 style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;"><ion-icon name="cube" style="color: #ff5c8a;"></ion-icon> Order History</h2>
                        <?php if (isset($_SESSION['delete_success'])): ?>
                            <div style="background: #e8f5e9; color: #2e7d32; padding: 8px 15px; border-radius: 6px; font-size: 14px; font-weight: 500;">
                                <i class="fa fa-check-circle"></i> <?php echo $_SESSION['delete_success']; unset($_SESSION['delete_success']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if (empty($orders)): ?>
                        <div class="no-address">
                            <ion-icon name="cart-outline" style="font-size: 40px; color: #ddd;"></ion-icon>
                            <p style="margin-top: 10px;">You haven't placed any orders yet.</p>
                        </div>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 20px;">
                            <?php foreach ($orders as $order): ?>
                                <div style="border: 1px solid #eaeaea; border-radius: 8px; padding: 20px; background: #fff; transition: 0.3s;" onmouseover="this.style.borderColor='#ffd1dc'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.06)';" onmouseout="this.style.borderColor='#eaeaea'; this.style.boxShadow='none';">
                                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">
                                        <div style="display: flex; align-items: flex-start; gap: 10px;">
                                            <div>
                                                <strong style="color: #333; font-size: 16px;">Order #<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></strong><br>
                                                <span style="color: #888; font-size: 13px;"><?php echo date('d M, Y h:i A', strtotime($order['created_at'])); ?></span>
                                            </div>
                                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this order from your history? This action cannot be undone.');" style="margin-top: 2px;">
                                                <input type="hidden" name="action" value="delete_order">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <button type="submit" style="background: none; border: none; color: #ccc; cursor: pointer; padding: 5px; transition: 0.3s;" onmouseover="this.style.color='#f44336';" onmouseout="this.style.color='#ccc';" title="Delete Order">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <div style="text-align: right;">
                                            <strong style="color: #e91e63; font-size: 18px;">₹ <?php echo number_format((float)$order['total_amount'], 2); ?></strong><br>
                                            <div style="margin-top: 5px;">
                                                <?php 
                                                    $status = $order['status'] ?? 'Pending';
                                                    $statusColor = '#ffa000'; // Pending
                                                    if ($status === 'Shipped') $statusColor = '#1976d2';
                                                    if ($status === 'Delivered') $statusColor = '#388e3c';
                                                ?>
                                                <span style="background: <?php echo $statusColor; ?>; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase;"><?php echo $status; ?></span>
                                            </div>
                                            <?php if ($order['delivery_date']): ?>
                                                <span style="color: #1aae3b; font-size: 13px; font-weight: 600;">Exp. Delivery: <?php echo htmlspecialchars(date('d M, Y', strtotime($order['delivery_date']))); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div style="display: flex; flex-direction: column; gap: 10px;">
                                        <?php 
                                            $cartItems = json_decode($order['cart_json'], true) ?: [];
                                            foreach ($cartItems as $item): 
                                                // Handle both old ID-only and new object format
                                                $pid = is_array($item) ? ($item['id'] ?? '') : $item;
                                                $qty = is_array($item) ? ($item['qty'] ?? 1) : 1;
                                                $variant = is_array($item) ? ($item['variant'] ?? 'Classic') : 'Classic';
                                                
                                                $prod = $productsArray[$pid] ?? null;
                                                if ($prod):
                                        ?>
                                            <div style="display: flex; gap: 15px; align-items: center;">
                                                <img src="<?php echo htmlspecialchars($prod['images'][0] ?? 'images/default.jpg'); ?>" style="width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 1px solid #f0f0f0;">
                                                <div style="flex: 1;">
                                                    <div style="font-weight: 600; color: #444; font-size: 15px;"><?php echo htmlspecialchars($prod['title']); ?> (<?php echo htmlspecialchars($variant); ?>)</div>
                                                    <div style="color: #666; font-size: 14px;">₹ <?php echo number_format((float)($item['price'] ?? $prod['price']), 2); ?> <span style="color: #aaa; font-size: 13px;">x <?php echo $qty; ?></span></div>
                                                </div>
                                            </div>
                                        <?php 
                                                endif;
                                            endforeach; 
                                        ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        </div>
    </div>

    <!-- PREMIUM FOOTER -->
    <footer class="premium-footer" style="margin-top: 50px;">
        <div class="footer-container">
            <div class="footer-col brand-col">
                <h2 style="font-family: 'Times New Roman', serif;">Rosery Hub</h2>
                <p>With Love 'N' Regards. Delivering fresh, premium flowers for every occasion across the country.</p>
                <div class="social-links">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-instagram"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.php">Shop All</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="contact.php">Contact Support</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Customer Care</h3>
                <ul>
                    <li><a href="#">Track Order</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="contact.php">FAQs</a></li>
                </ul>
            </div>
            <div class="footer-col newsletter-col">
                <h3>Newsletter</h3>
                <p>Subscribe to receive updates, access to exclusive deals, and more.</p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Enter your email address">
                    <button type="button">Subscribe</button>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Rosery Hub. All rights reserved.</p>
            <div class="payment-icons">
                <i class="fa fa-cc-visa"></i>
                <i class="fa fa-cc-mastercard"></i>
                <i class="fa fa-cc-paypal"></i>
                <i class="fa fa-cc-amex"></i>
            </div>
        </div>
    </footer>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>
