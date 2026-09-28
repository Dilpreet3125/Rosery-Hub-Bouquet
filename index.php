<?php session_start(); require_once 'db.php'; ?>

<!DOCTYPE html>
<html>

<head>

    <title>Rosery Hub</title>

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
</head>

<body>

    <!-- TOP OFFER BAR -->
    <div class="top-offer-bar">
        🎉 FREE DELIVERY ON ORDERS OVER INR 999! SHOP NOW 🎉
    </div>

    <!-- BRANDING BANNER -->
    <div class="branding-banner">
        <h1>Rosery Hub</h1>
        <p>With Love 'N' Regards</p>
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
                <a href="#" onclick="toggleWishlistModal(event)" class="nav-action-link"><ion-icon
                        name="heart-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link"><ion-icon name="cart-outline"></ion-icon><span
                        class="cart-badge">2</span></a>
            </div>
        </nav>
    </header>

    <!-- ABOUT -->

    <div id="about-us">

        <section class="about-us-section">

            <div id="about-content">

                <img src="images/peach1.jpg" class="about-us-image">

                <div class="text">

                    <h2>About Us</h2>

                    <h5>
                        <span style="color:red">Rosery Hub</span>
                        <span>& Designer</span>
                    </h5>

                    <p>
                        Flowers are a great way to express your feelings.
                    </p>

                    <p>
                        Rosery Hub started its operations from the beautiful Garden City-Jalandhar. It's our customers'
                        love and desire that helped us setup this online store.We strive to provide the best service in
                        our industry and stand behind every item we sell.We hope you enjoy visiting our site and are
                        pleased with every purchase you make
                    </p>

                </div>

            </div>

        </section>

    </div>


    <!-- SERVICES -->

    <section class="services-section">

        <div class="service-header">

            <h1>Our Services</h1>

            <p>
                We provide premium floral services.
            </p>

        </div>


        <!-- FEATURES -->

        <div class="service-features">

            <div class="feature-box">

                <ion-icon name="card-outline"></ion-icon>

                <h3>Easy Payment</h3>

                <p>Secure payment</p>

            </div>


            <div class="feature-box">

                <ion-icon name="car-outline"></ion-icon>

                <h3>Fast Delivery</h3>

                <p>Same day delivery</p>

            </div>


            <div class="feature-box">

                <ion-icon name="camera-outline"></ion-icon>

                <h3>Real Photos</h3>

                <p>Original products</p>

            </div>

        </div>


        <!-- SERVICE CARDS -->

        <div class="service-cards">

            <div class="service-card">

                <div class="image-slider">

                    <img src="images/peach1.jpg" class="active">

                    <img src="images/pink.jpg">

                    <img src="images/white.jpg">

                </div>

                <h2>Custom Bouquets</h2>

                <p>Handcrafted arrangements.</p>

                <button onclick="buyActiveSliderProduct(this, event)">Buy Now</button>

            </div>


            <div class="service-card">

                <div class="image-slider">

                    <img src="images/rose.jpg" class="active">

                    <img src="images/orange.jpg">

                    <img src="images/yellow.jpg">

                </div>

                <h2>Real Beauty</h2>

                <p> Floral designs.</p>

                <button onclick="buyActiveSliderProduct(this, event)">Buy Now</button>

            </div>


            <div class="service-card">

                <div class="image-slider">

                    <img src="images/slide.2.jpg" class="active">

                    <img src="images/mix.jpg">

                    <img src="images/lavender1.jpg">

                </div>

                <h2>Gift Packaging</h2>

                <p>Premium packaging.</p>

                <button onclick="buyActiveSliderProduct(this, event)">Buy Now</button>

            </div>

        </div>





        <!-- SLIDER -->

        <h1 class="section-heading">

            The Best Gift For Your Loved Ones

        </h1>


        <div id="slideshow">

            <div class="slide-wrapper">

                <div class="slide"></div>

                <div class="slide"></div>

                <div class="slide"></div>

                <div class="slide"></div>

            </div>

        </div>
        <!-- CUSTOMER REVIEW -->

        <section class="review-section">

            <h1 class="review-title">Customer Reviews</h1>

            <div class="review-container">

                <div class="review-card">

                    <p class="review-text">
                        Beautiful flowers and fast delivery.
                    </p>

                    <h3>Simran Kaur</h3>

                    <span>★★★★★</span>

                </div>


                <div class="review-card">

                    <p class="review-text">
                        Packaging was amazing.
                    </p>

                    <h3>Rahul Sharma</h3>

                    <span>★★★★★</span>

                </div>


                <div class="review-card">

                    <p class="review-text">
                        Best flower shop.
                    </p>

                    <h3>Priya Mehta</h3>

                    <span>★★★★☆</span>

                </div>

                <div class="review-card">

                    <p class="review-text">
                        Loved the packaging of the bouquet
                    </p>

                    <h3>Rohit</h3>

                    <span>★★★★☆</span>


                </div>

                <div class="review-card">

                    <p class="review-text">
                        fresh flowers bouquet.I loved it. </p>

                    <h3>Priya</h3>

                    <span>★★★★★ </span>
                </div>

                <div class="review-card">

                    <p class="review-text">
                        Beautiful bouquets and timely delivery. </p>

                    <h3>Niayamt</h3>

                    <span>★★★★★ </span>
                </div>

            </div>

        </section>

    </section>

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


    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js">
    </script>


    <script>

        const sliders =
            document.querySelectorAll('.image-slider');

        sliders.forEach(slider => {

            let images =
                slider.querySelectorAll('img');

            let index = 0;

            setInterval(() => {

                images[index].classList.remove('active');

                index = (index + 1) % images.length;

                images[index].classList.add('active');

            }, 2500);

        });

        function buyActiveSliderProduct(btn, event) {
            if (event) event.preventDefault();
            const card = btn.closest('.service-card');
            const activeImg = card.querySelector('.image-slider img.active');
            if (!activeImg) return;

            const src = activeImg.getAttribute('src');
            let productId = 'classic'; // default

            if (src.includes('peach')) productId = 'peach';
            else if (src.includes('pink.jpg')) productId = 'pink';
            else if (src.includes('white.jpg')) productId = 'white';
            else if (src.includes('rose.jpg')) productId = 'red';
            else if (src.includes('orange.jpg')) productId = 'orange';
            else if (src.includes('yellow.jpg')) productId = 'yellow';
            else if (src.includes('mix.jpg')) productId = 'mix';
            else if (src.includes('lavender')) productId = 'lavender';
            else if (src.includes('slide.2.jpg')) productId = 'classic';

            window.location.href = 'product-details.php?id=' + productId;
        }

    </script>

</body>

</html>