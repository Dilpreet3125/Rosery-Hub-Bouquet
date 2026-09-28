<?php
session_start();
require_once 'db.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Product Catalog - Rosery Hub</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script>
        window.productsData = <?= getProductsJson($conn) ?>;
        window.userSession = <?= json_encode([
            'isLoggedIn' => $_SESSION['isLoggedIn'] ?? false,
            'userName' => $_SESSION['userName'] ?? 'User',
            'userEmail' => $_SESSION['userEmail'] ?? '',
            'userId' => $_SESSION['userId'] ?? '',
            'userPhone' => $_SESSION['userPhone'] ?? ''
        ]) ?>;
    </script>
    <script src="product.js"></script>
    <script src="common.js"></script>
</head>

<body>
    <!-- Sticky Recently Viewed -->
    <div class="recently-viewed-tab" onclick="toggleRecentlyViewed()">
        <i class="fa fa-gift"></i> Recently Viewed
    </div>

    <!-- REVISED RECENTLY VIEWED SLIDE PANEL -->
    <div class="recently-viewed-panel" id="recentPanel">
        <div class="panel-header">
            <button onclick="toggleRecentlyViewed()" class="close-btn">&times;</button>
            <h3>Recently Viewed Products</h3>
            <i class="fa fa-gift gift-icon"></i>
        </div>
        <div class="panel-content" id="recentContent">
            <!-- Dynamically populated via localStorage -->
        </div>
    </div>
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
                    <li><a href="product.php">Collection</a></li>
                    <li><a href="product.php?filter=bestsellers">Best Sellers</a></li>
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

                <a href="login.php" id="authLink" class="nav-action-link"><ion-icon
                        name="person-circle-outline"></ion-icon></a>
                <a href="wishlist.php" class="nav-action-link"><ion-icon name="heart-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link"><ion-icon name="cart-outline"></ion-icon>
                    <span class="cart-badge hidden" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>

    <div class="content">
        <section class="product-section">
            <h1 class="section-heading">Product Catalog</h1>

            <div class="product-grid">
                <?php
                // Build query based on filter
                $filter = isset($_GET['filter']) ? $_GET['filter'] : '';
                $sql = "SELECT * FROM products";
                if ($filter === 'bestsellers') {
                    $sql .= " WHERE is_bestseller = 1";
                }
                $res = $conn->query($sql);
                if ($res && $res->num_rows > 0) {
                    while ($row = $res->fetch_assoc()) {
                        $id = $row['product_slug'];
                        $title = htmlspecialchars($row['title'], ENT_QUOTES);
                        $price = (int)$row['price'];
                        $images = json_decode($row['images'], true);
                        if (!is_array($images)) $images = [];
                        $primary_img = isset($images[0]) ? htmlspecialchars($images[0], ENT_QUOTES) : 'images/rose.jpg';
                        
                        // Default mock values for rating since they aren't in schema
                        $rating = '4.8';
                        $reviews = '120';
                        
                        echo '<div class="product-card">';
                        echo '    <div class="img-container">';
                        echo '        <a href="product-details.php?id=' . $id . '">';
                        echo '            <img src="' . $primary_img . '" alt="' . $title . '">';
                        echo '        </a>';
                        echo '        <a href="#" class="heart-btn" data-id="' . $id . '" title="Add to Wishlist"';
                        echo '            onclick="toggleWishlist(\'' . $id . '\', event)"><i class="fa fa-heart-o"></i></a>';
                        echo '        <a href="#" class="hover-buy-btn" onclick="protectedAction(\'buy\',event,\'' . $id . '\')">Buy Now</a>';
                        echo '    </div>';
                        echo '    <div class="card-details">';
                        echo '        <h1>' . $title . '</h1>';
                        echo '        <p class="price">INR ' . $price . '</p>';
                        echo '        <p class="rating">' . $rating . ' <span class="star">★</span> <span class="reviews">(' . $reviews . ')</span></p>';
                        echo '        <p class="delivery">Earliest Delivery: <span class="highlight">Today</span></p>';
                        echo '    </div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No products found.</p>';
                }
                ?>
            </div>
        </section>
    </div>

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