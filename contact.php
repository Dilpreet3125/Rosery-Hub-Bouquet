<?php
session_start();
require_once 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $subject = trim($_POST['subject'] ?? '');

    if (!empty($firstname) && !empty($phone) && !empty($subject)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (firstname, phone, city, subject) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $firstname, $phone, $city, $subject);
        if ($stmt->execute()) {
            header("Location: thanku_contact.php");
            exit;
        } else {
            $error = "Failed to send message. Please try again later.";
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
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
</head>

<body>
    <!-- TOP OFFER BAR -->
    <div class="top-offer-bar">
        🎉 FREE DELIVERY ON ORDERS OVER INR 999! SHOP NOW 🎉
    </div>

    <!-- STICKY NAVBAR -->
    <header class="premium-header" id="mainHeader">
        <nav class="main-nav">
            <div class="mobile-toggle" onclick="toggleMobileMenu()">
                <i class="fa fa-bars"></i>
            </div>

            <div class="nav-left">
                <a href="index.php" class="brand-logo-nav">
                    Rosery<span>Hub</span>
                </a>

                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.php?filter=bestsellers">Best Sellers</a></li>
                    <li><a href="product.php">Collection</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="nav-right">
                <div class="nav-search-wrapper">
                    <input type="text" id="liveSearchInput" placeholder="Flower Bouq" autocomplete="off"
                        onkeyup="handleLiveSearch(event)" onfocus="showSearchSuggestions()"
                        onblur="setTimeout(hideSearchSuggestions, 200)">
                    <i class="fa fa-search" onclick="executeSearch()"></i>
                    <div class="search-suggestions" id="searchSuggestions"></div>
                </div>

                <a href="#" id="authLink" class="nav-action-link"><ion-icon name="person-circle-outline"></ion-icon></a>
                <a href="#" onclick="toggleWishlistModal(event)" class="nav-action-link"><ion-icon
                        name="heart-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link"><ion-icon name="cart-outline"></ion-icon><span
                        class="cart-badge hidden" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>

    <div class="container contact-container">

        <div class="contact-heading">
            <h2>Contact Us</h2>
            <p>Leave us a message:</p>
        </div>

        <div class="row">
            <div class="column">
                <img src="images/contact1.jpg" alt="Contact" class="contact-image">
            </div>
            <div class="column">
                <form action="contact.php" method="POST">
                    <?php if (!empty($error)): ?>
                        <div
                            style="color: #d32f2f; background: #ffebee; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; font-weight: bold;">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    <label for="fname">First Name</label>
                    <input type="text" id="fname" name="firstname" placeholder="Your name..">

                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="Enter your phone number" required>
                    <label>City</label>
                    <input type="text" name="city" placeholder="Enter your city" required>
                    <label for="subject">Subject</label>
                    <textarea id="subject" name="subject"
                        placeholder="Write bouquet type, delivery address, special instructions..."
                        style="height:170px"></textarea>
                    <input type="submit" value="Submit">
                </form>
            </div>
        </div>
    </div>


    <!-- FOOTER -->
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