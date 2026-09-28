<?php session_start(); require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Rosery Hub</title>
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
        .order-success-container {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 50px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.06);
            text-align: center;
        }

        .success-icon-wrapper {
            width: 80px;
            height: 80px;
            background: #e8f5e9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }

        .success-icon-wrapper i {
            color: #4caf50;
            font-size: 40px;
        }

        .order-success-container h1 {
            color: #2e2e2e;
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 700;
            font-family: 'Times New Roman', serif;
        }

        .order-success-container p {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .order-details-box {
            background: #fdfdfd;
            border: 1px dashed #dcdcdc;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 35px;
        }

        .order-detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .order-detail-row:last-child {
            margin-bottom: 0;
            border-bottom: none;
            padding-bottom: 0;
        }

        .order-detail-row span.label {
            color: #888;
            font-weight: 500;
        }

        .order-detail-row span.value {
            color: #333;
            font-weight: 700;
        }

        .success-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn-track {
            background: #111;
            color: #fff;
            padding: 14px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-track:hover { background: #333; color: #fff; }

        .btn-continue {
            background: #ff5c8a;
            color: #fff;
            padding: 14px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-continue:hover { background: #e84c78; color: #fff; }

    </style>
</head>

<body>

    <?php 
        $order_id = $_GET['order'] ?? ('RH-' . mt_rand(100000, 999999)); 
        $date = date('d M Y');
    ?>

    <div class="order-success-container">
        <div class="success-icon-wrapper">
            <i class="fa fa-check"></i>
        </div>
        <h1>Order Placed Successfully!</h1>
        <p>Thank you for choosing Rosery Hub. Your beautiful arrangement is being prepared with Love 'N' Regards. A confirmation email has been sent to you.</p>
        
        <div class="order-details-box">
            <div class="order-detail-row">
                <span class="label">Order Number</span>
                <span class="value"><?= htmlspecialchars($order_id) ?></span>
            </div>
            <div class="order-detail-row">
                <span class="label">Date</span>
                <span class="value"><?= $date ?></span>
            </div>
            <div class="order-detail-row">
                <span class="label">Payment Method</span>
                <span class="value"><?= htmlspecialchars($_GET['payment'] ?? 'Securely Processed') ?></span>
            </div>
        </div>

        <div class="success-buttons">
            <a href="index.php" class="btn-continue">Continue Shopping</a>
        </div>
    </div>

    <script>
        // Clear cart globally after successful checkout
        localStorage.setItem('roseryCart', '[]');
        localStorage.setItem('cartCount', '0');
        if(typeof updateNavbar === 'function') updateNavbar();
    </script>

    <!-- PREMIUM FOOTER -->
    <footer class="premium-footer">
        <div class="footer-container">
            <div class="footer-col brand-col">
                <h2 style="font-family: 'Times New Roman', serif;">Rosery Hub</h2>
                <p>With Love 'N' Regards. Delivering fresh, premium flowers for every occasion across the country.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/"><i class="fa fa-facebook"></i></a>
                    <a href="https://www.instagram.com/dilpreet_3125/"><i class="fa fa-instagram"></i></a>
                    <a href="https://x.com/?lang=en-in"><i class="fa fa-twitter"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.php">Shop All</a></li>
                    <li><a href="index.php#about-us">About Us</a></li>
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
                    <button type="submit">Subscribe</button>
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