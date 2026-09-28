<?php session_start(); require_once 'db.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Wishlist - Rosery Hub</title>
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
    <script src="common.js"></script>
    <style>
        .wishlist-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
            min-height: 500px;
        }

        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .wishlist-title {
            font-size: 36px;
            font-family: serif;
            text-align: center;
            margin-bottom: 20px;
            color: #111;
        }
    </style>
</head>

<body style="background: #fff0f5; background-size: cover;">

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
                    <input type="text" id="liveSearchInput" placeholder="Search..." autocomplete="off"
                        onkeyup="handleLiveSearch(event)" onfocus="showSearchSuggestions()"
                        onblur="setTimeout(hideSearchSuggestions, 200)">
                    <i class="fa fa-search" onclick="executeSearch()"></i>
                    <div class="search-suggestions" id="searchSuggestions"></div>
                </div>
                <a href="login.php" id="authLink" class="nav-action-link"><ion-icon
                        name="person-circle-outline"></ion-icon></a>
                <a href="wishlist.php" class="nav-action-link active"><ion-icon name="heart-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link"><ion-icon name="cart-outline"></ion-icon><span
                        class="cart-badge hidden" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>

    <div class="wishlist-container">
        <div id="wishlistTitleArea">
            <h1 class="wishlist-title">My Wishlist</h1>
        </div>

        <!-- EMPTY STATE (Visible by default) -->
        <div class="empty-view-container" id="emptyWishlistState">
            <div class="empty-view-left">
                <img src="images/wishlist_empty_roses.png" alt="Empty Wishlist">
            </div>
            <div class="empty-view-right">
                <h1>Oops!</h1>
                <p>Your wishlist seems to be empty.<br>Let's find something for you.</p>

                <div class="empty-view-action">
                    Can't see the items in your wishlist? Try logging in.
                </div>
                <div style="margin-bottom: 20px;">
                    <a href="#" onclick="openLoginModal()" class="btn-secondary">Log In</a>
                </div>

                <div class="empty-view-divider"></div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="font-size: 15px; color: #813248; margin: 0; font-weight: 700;">Browse Collections</h3>
                    <a href="index.php" style="color: #999; font-size: 13px; text-decoration: none;">Go to Home</a>
                </div>

                <div class="collection-cards" style="display: flex; gap: 15px;">
                    <a href="product.php" class="collection-card"
                        style="flex: 1; border: 1px solid #eee; border-radius: 8px; overflow: hidden; text-decoration: none;">
                        <img src="images/mix.jpg" alt="Same Day" style="width: 100%; height: 90px; object-fit: cover;">
                        <span
                            style="display: block; padding: 10px; color: #333; font-size: 13px; font-weight: 600;">Same
                            Day</span>
                    </a>
                    <a href="product.php?filter=bestsellers" class="collection-card"
                        style="flex: 1; border: 1px solid #eee; border-radius: 8px; overflow: hidden; text-decoration: none;">
                        <img src="images/red1.jpg" alt="Best Sellers"
                            style="width: 100%; height: 90px; object-fit: cover;">
                        <span
                            style="display: block; padding: 10px; color: #333; font-size: 13px; font-weight: 600;">Best
                            Sellers</span>
                    </a>
                    <a href="product.php" class="collection-card"
                        style="flex: 1; border: 1px solid #eee; border-radius: 8px; overflow: hidden; text-decoration: none;">
                        <img src="images/peach1.jpg" alt="Birthday"
                            style="width: 100%; height: 90px; object-fit: cover;">
                        <span
                            style="display: block; padding: 10px; color: #333; font-size: 13px; font-weight: 600;">Birthday</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- FILLED STATE -->
        <div id="wishlistGrid" class="wishlist-grid" style="display: none;">
            <!-- Dynamically populated -->
        </div>
    </div>

    <!-- FOOTER -->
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

    <script>
        function renderWishlist() {
            const pData = window.productsData || {};
            let wishlist = JSON.parse(localStorage.getItem('roseryWishlist')) || [];

            // Filter out any IDs that don't exist in our current productsData
            wishlist = wishlist.filter(id => pData[id]);

            const grid = document.getElementById('wishlistGrid');
            const emptyState = document.getElementById('emptyWishlistState');
            const titleArea = document.getElementById('wishlistTitleArea');

            if (wishlist.length === 0) {
                emptyState.style.display = 'flex';
                grid.style.display = 'none';
                // Keep title visible for context
                if (titleArea) titleArea.style.display = 'block';
            } else {
                emptyState.style.display = 'none';
                grid.style.display = 'grid';
                if (titleArea) titleArea.style.display = 'block';
                grid.innerHTML = '';

                const pData = window.productsData || {};

                wishlist.forEach(id => {
                    const product = pData[id];
                    if (product) {
                        grid.innerHTML += `
                            <div class="product-card" style="position: relative;">
                                <div class="img-container">
                                    <a href="product-details.php?id=${id}">
                                        <img src="${product.images[0]}" alt="${product.title}">
                                    </a>
                                    <button class="heart-btn active" onclick="removeFromWishlist('${id}')" style="background: white; border: none; cursor: pointer; position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); color: #ff5c8a;">
                                        <i class="fa fa-heart"></i>
                                    </button>
                                </div>
                                <div class="card-details">
                                    <h1>${product.title}</h1>
                                    <p class="price">INR ${product.price}</p>
                                    <div class="btn-group" style="margin-top: 15px;">
                                        <button class="buy-btn" onclick="protectedAction('buy', event, '${id}')">Buy Now</button>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                });
            }
        }

        function removeFromWishlist(id) {
            let wishlist = JSON.parse(localStorage.getItem('roseryWishlist')) || [];
            wishlist = wishlist.filter(item => item !== id);
            localStorage.setItem('roseryWishlist', JSON.stringify(wishlist));
            renderWishlist();
            if (typeof updateWishlistUI === 'function') updateWishlistUI();
        }

        document.addEventListener('DOMContentLoaded', renderWishlist);
    </script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
</body>

</html>