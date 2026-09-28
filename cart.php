<?php session_start(); require_once 'db.php'; ?>
<!DOCTYPE html>
<html>

<head>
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
    <script src="common.js"></script>
    <style>
        .cart-page-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            min-height: 500px;
        }

        /* Empty Cart State Styles matching the image layout */
        .empty-cart-container {
            display: flex;
            align-items: stretch;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin: 40px auto;
            max-width: 1000px;
        }

        .empty-cart-left {
            flex: 1.2;
            padding: 40px;
            text-align: center;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-cart-left img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .empty-cart-right {
            flex: 1;
            padding: 50px 40px;
            text-align: center;
            background: #fdfdfd;
            border-left: 1px solid #f0f0f0;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .empty-cart-right h1 {
            color: #d8303e;
            font-size: 38px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .empty-cart-right p {
            color: #444;
            font-size: 16px;
            margin-bottom: 20px;
            line-height: 1.6;
            font-weight: 500;
        }

        .empty-cart-login {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
            margin-bottom: 30px;
        }

        .empty-cart-login .btn-login {
            display: inline-block;
            background: #eaf1fa;
            color: #1a73e8;
            padding: 6px 18px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            margin-left: 10px;
            transition: 0.3s;
        }

        .empty-cart-login .btn-login:hover {
            background: #d4e3f5;
        }

        .empty-cart-divider {
            width: 100%;
            height: 1px;
            background: #eaeaea;
            margin: 20px auto 30px;
        }

        .browse-collections-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .browse-collections-header h3 {
            color: #663399;
            /* Deep purple */
            font-size: 15px;
            margin: 0;
            text-align: left;
            font-weight: 700;
        }

        .browse-collections-header a {
            color: #999;
            font-size: 13px;
            text-decoration: none;
            font-weight: 500;
        }

        .browse-collections-header a:hover {
            color: #666;
            text-decoration: underline;
        }

        .collection-cards {
            display: flex;
            gap: 15px;
        }

        .collection-card {
            flex: 1;
            background: #fff;
            border: 1px solid #eaeaea;
            border-radius: 6px;
            overflow: hidden;
            text-decoration: none;
            transition: box-shadow 0.3s, border-color 0.3s;
        }

        .collection-card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            border-color: #ddd;
        }

        .collection-card img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            display: block;
        }

        .collection-card span {
            display: block;
            padding: 10px 5px;
            color: #333;
            font-size: 13px;
            font-weight: 600;
        }

        /* Generic Cart Items (If not empty) */
        .cart-items-container {
            display: none;
            /* By default hidden unless cart count > 0 */
            padding: 40px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .cart-items-container h2 {
            margin-bottom: 20px;
            color: #333;
            font-weight: 600;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eaeaea;
        }

        .cart-item h4 {
            margin: 0 0 5px;
            color: #222;
        }

        .cart-item p {
            margin: 0;
            color: #777;
            font-size: 14px;
        }

        .checkout-btn {
            display: block;
            width: 200px;
            margin: 30px auto 0;
            padding: 15px;
            background: #ff5c8a;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            transition: 0.3s;
        }

        .checkout-btn:hover {
            background: #e84c78;
        }

        @media (max-width: 800px) {
            .empty-cart-container {
                flex-direction: column;
            }

            .empty-cart-right {
                border-left: none;
                border-top: 1px solid #f0f0f0;
            }

            .collection-cards {
                flex-direction: column;
            }
        }
    </style>
</head>

<body style="background: url('images/bb.jpg') no-repeat center center fixed; background-size: cover;">

    <!-- TOP OFFER BAR -->
    <div class="top-offer-bar">
        🎉 FREE DELIVERY ON ORDERS OVER INR 999! SHOP NOW 🎉
    </div>

    <!-- BRANDING BANNER REMOVED -->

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

                <a href="#" id="authLink" class="nav-action-link"><ion-icon name="person-circle-outline"></ion-icon></a>
                <a href="#" onclick="toggleWishlistModal(event)" class="nav-action-link"><ion-icon
                        name="heart-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link active"><ion-icon name="cart-outline"></ion-icon>
                    <span class="cart-badge hidden" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>

    <div class="cart-page-container">

        <!-- EMPTY CART STATE -->
        <div class="empty-cart-container" id="emptyCartState">
            <div class="empty-cart-left">
                <img src="images/empty_cart_illustration.png" alt="Empty Cart Illustration">
            </div>
            <div class="empty-cart-right">
                <h1>Oops!</h1>
                <p>Your cart seems to be empty.<br>Let's find something for you.</p>

                <div class="empty-cart-login" id="cartLoginPrompt">
                    Can't see the items in your cart? Try logging in.
                    <a href="#" onclick="openLoginModal(); return false;" class="btn-login">Log In</a>
                </div>

                <div class="empty-cart-divider"></div>

                <div class="browse-collections-header">
                    <h3>Browse Collections</h3>
                    <a href="index.php">Go to Home</a>
                </div>

                <div class="collection-cards">
                    <a href="product.php" class="collection-card">
                        <img src="images/mix.jpg" alt="Same Day">
                        <span>Same Day</span>
                    </a>
                    <a href="product.php" class="collection-card">
                        <img src="images/special.jpg" alt="Personalized">
                        <span>Personalized</span>
                    </a>
                    <a href="product.php?filter=bestsellers" class="collection-card">
                        <!-- 'images/peach1.jpg' serves as a fine placeholder that exists in repo -->
                        <img src="images/peach1.jpg" alt="Birthday">
                        <span>Birthday</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- FILLED CART STATE (Placeholder) -->
        <div class="cart-items-container" id="filledCartState">
            <h2>Your Cart Items</h2>
            <div id="cartItemsList"></div>

            <div
                style="text-align: right; margin-top: 30px; font-size: 22px; font-weight: bold; padding-top: 20px; border-top: 2px solid #eaeaea;">
                Total: INR <span id="cartTotal"></span>
            </div>

            <button class="checkout-btn" onclick="checkout()">Proceed to Checkout</button>
        </div>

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

    <script>
        function renderCart() {
            let cart = JSON.parse(localStorage.getItem('roseryCart')) || [];
            let cartCount = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
            localStorage.setItem('cartCount', cartCount.toString());

            const emptyState = document.getElementById('emptyCartState');
            const filledState = document.getElementById('filledCartState');

            if (cartCount === 0) {
                emptyState.style.display = 'flex';
                filledState.style.display = 'none';

                // Update badge globally
                const badge = document.querySelector('.cart-badge');
                if (badge) badge.innerText = '0';
            } else {
                emptyState.style.display = 'none';
                filledState.style.display = 'block';

                const list = document.getElementById('cartItemsList');
                list.innerHTML = '';
                let total = 0;

                cart.forEach((item, index) => {
                    // Backwards compat / default handling
                    let productId = typeof item === 'string' ? item : item.id;
                    let variant = item.variant || 'Classic';
                    
                    let product = window.productsData[productId];
                    if (!product) {
                        product = { title: "Custom Bouquet", price: 999, images: ['images/peach1.jpg'] };
                    }
                    
                    let price = item.price || product.price;
                    let qty = item.qty || 1;

                    list.innerHTML += `<div class="cart-item">
                        <div style="display: flex; gap: 15px; align-items: center;">
                            <img src="${product.images[0]}" alt="${product.title}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                            <div>
                                <h4>${product.title}</h4>
                                <p style="font-size: 13px; color: #777;">Variant: ${variant}</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 20px;">
                            <div style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 4px; overflow: hidden;">
                                <button onclick="updateCartQty(${index}, -1)" style="background: #fff; border: none; padding: 6px 12px; cursor: pointer; font-size: 16px; color: #333; border-right: 1px solid #ddd;">-</button>
                                <span style="padding: 6px 16px; font-weight: bold; font-size: 14px; background: #fafafa;">${qty}</span>
                                <button onclick="updateCartQty(${index}, 1)" style="background: #fff; border: none; padding: 6px 12px; cursor: pointer; font-size: 16px; color: #333; border-left: 1px solid #ddd;">+</button>
                            </div>
                            <div style="font-weight: bold; font-size: 18px; color: #111; min-width: 100px; text-align: right;">INR ${price * qty}</div>
                            <button onclick="removeFromCart(${index})" style="background: none; border: none; color: #d32f2f; cursor: pointer; font-size: 18px;" title="Remove"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>`;
                    total += parseInt(price) * qty;
                });
                document.getElementById('cartTotal').innerText = total;

                // Update badge globally
                const badge = document.querySelector('.cart-badge');
                if (badge) badge.innerText = cartCount.toString();
            }

            // Hide login prompt if already logged in
            if (isLoggedIn()) {
                const loginPrompt = document.getElementById('cartLoginPrompt');
                if (loginPrompt) loginPrompt.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderCart();
        });

        function removeFromCart(index) {
            let cart = JSON.parse(localStorage.getItem('roseryCart')) || [];
            cart.splice(index, 1);
            localStorage.setItem('roseryCart', JSON.stringify(cart));
            renderCart();
            updateNavbar(); // from common.js
        }

        function updateCartQty(index, delta) {
            let cart = JSON.parse(localStorage.getItem('roseryCart')) || [];
            if (cart[index]) {
                cart[index].qty = (cart[index].qty || 1) + delta;
                if (cart[index].qty < 1) cart[index].qty = 1; // Enforce min 1 logically
                localStorage.setItem('roseryCart', JSON.stringify(cart));
                renderCart();
                updateNavbar();
            }
        }

        function checkout() {
            if (!isLoggedIn()) {
                openLoginModal();
            } else {
                window.location.href = 'checkout.php';
            }
        }
    </script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
</body>

</html>