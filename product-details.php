<?php session_start(); require_once 'db.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Classic Brown Roses - Rosery Hub</title>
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
    <script src="common.js?v=3.5"></script>
    <style>
        /* Interactive Rating Stars */
        .rating-input { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 5px; margin: 15px 0; }
        .rating-input input { display: none; }
        .rating-input label { font-size: 30px; color: #ccc; cursor: pointer; transition: 0.2s; }
        .rating-input label:hover, .rating-input label:hover ~ label, .rating-input input:checked ~ label { color: #f39c12; }

        .write-review-btn { background: #ff5c8a; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: 600; margin-bottom: 20px; transition: 0.3s; }
        .write-review-btn:hover { background: #e04b76; transform: translateY(-2px); }
        
        #reviewFormContainer { background: rgba(255,255,255,0.9); padding: 25px; border-radius: 12px; margin-bottom: 30px; border: 1px solid #eee; display: none; animation: slideDown 0.4s ease-out; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }

        #reviewForm textarea { width: 100%; border: 1px solid #ddd; border-radius: 8px; padding: 15px; font-family: inherit; margin-bottom: 15px; resize: vertical; min-height: 100px; }
        .btn-submit-review { background: #333; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        
        .review-card { animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .empty-reviews { text-align: center; padding: 40px; color: #777; font-style: italic; }
    </style>
</head>

<body style="background: url('images/bb.jpg') no-repeat center center fixed; background-size: cover;">
    <script>
        // Initialize productId immediately
        window.productId = new URLSearchParams(window.location.search).get('id');
    </script>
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

                <?php if (isset($_SESSION['user'])) { ?>
                    <a href="logout.php" class="nav-action-link">Logout</a>
                <?php } else { ?>
                    <a href="login.php" class="nav-action-link">Login</a>
                <?php } ?>
                <a href="#" class="nav-action-link"><ion-icon name="person-circle-outline"></ion-icon></a>
                <a href="wishlist.php" onclick="toggleWishlistModal(event)" class="nav-action-link"><ion-icon
                        name="heart-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link"><ion-icon name="cart-outline"></ion-icon><span
                        class="cart-badge hidden" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="index.php">Home</a> / <a href="product.php">India</a> / <span>Classic Brown Roses</span>
    </div>

    <div class="product-details-container">
        <!-- LEFT: IMAGES -->
        <div class="product-gallery">
            <div class="thumbnail-list">
                <img src="images/brown.jpg" class="active" onclick="changeImage(this)">
                <img src="images/br1.jpg" onclick="changeImage(this)">
                <img src="images/br.webp" onclick="changeImage(this)">
            </div>
            <div class="main-image">
                <img id="mainProductImg" src="images/brown.jpg" alt="Classic Brown Roses">
            </div>
        </div>

        <!-- RIGHT: PRODUCT INFO -->
        <div class="product-info">
            <div class="tags">
                <span class="tag">Fast Delivery</span>
                <span class="tag">Risk Free Purchase</span>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between;">
                <h1 class="product-title">Classic Brown Roses</h1>
                <button id="wishlistBtn" onclick="toggleWishlist()"
                    style="background:none; border:none; cursor:pointer; font-size: 28px; color: #ff5c8a; transition: 0.3s;">
                    <i class="fa fa-heart-o"></i>
                </button>
            </div>
            <p class="viewers"><i class="fa fa-eye"></i> 8 People viewing this</p>

            <h2 class="product-price" id="displayPrice">INR 1019</h2>

            <div class="product-rating">
                <span class="stars">★★★★★</span>
                <a href="#reviews" class="rating-link">1012 ratings</a>
            </div>

            <!-- VARIANTS -->
            <div class="variant-grid">
                <div class="variant-box active" onclick="selectVariant(this, 1019)">
                    <div class="radio-header">
                        <input type="radio" name="variantOption" checked>
                        <div class="v-title">
                            <h4>Classic</h4>
                            <p>INR 1019</p>
                        </div>
                    </div>
                    <small>Bouquet of 12 Brown Roses with Green fillers in a premium wrapping along with a
                        ribbon.</small>
                </div>

                <div class="variant-box" onclick="selectVariant(this, 1979)">
                    <div class="radio-header">
                        <input type="radio" name="variantOption">
                        <div class="v-title">
                            <h4>Deluxe</h4>
                            <p>INR 1979</p>
                        </div>
                    </div>
                    <small>Bouquet of 24 Brown Roses with Green fillers in a premium wrapping along with a
                        ribbon.</small>
                </div>

                <div class="variant-box" onclick="selectVariant(this, 2989)">
                    <div class="radio-header">
                        <input type="radio" name="variantOption">
                        <div class="v-title">
                            <h4>Premium</h4>
                            <p>INR 2989</p>
                        </div>
                    </div>
                    <small>Bouquet of 36 Brown Roses with Green fillers in a premium wrapping along with a
                        ribbon.</small>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn-buy-now"
                    onclick="protectedAction('buy', event, window.productId, window.selectedVariantName, window.selectedVariantPrice)">BUY
                    NOW</button>
                <button class="btn-add-cart" onclick="protectedAction('cart', event, window.productId, window.selectedVariantName, window.selectedVariantPrice)">ADD TO CART</button>
            </div>
        </div>
    </div>

    <div class="product-bottom-section">
        <!-- TABS -->
        <div class="tabs">
            <button class="tab-link active" onclick="openTab('Description',event)">Description</button>
            <button class="tab-link" onclick="openTab('CareGuide')">Care Guide</button>
            <button class="tab-link" onclick="openTab('Delivery')">Delivery Information</button>
        </div>

        <div id="Description" class="tab-content" style="display:block;">
            <p>The timeless choice. 12 or more premium long-stemmed brown roses wrapped elegantly to convey your deepest
                emotions. A thoughtful and guaranteed-to-please gift.</p>
        </div>
        <div id="CareGuide" class="tab-content">
            <ul>
                <li>Upon receiving the bouquet, trim the stems at a 45-degree angle.</li>
                <li>Place them in a clean vase with fresh water.</li>
                <li>Change the water every 2 days to keep them fresh longer.</li>
                <li>Keep away from direct sunlight, heat sources, and ripening fruit.</li>
            </ul>
        </div>
        <div id="Delivery" class="tab-content">
            <p>Our standard delivery time is between 9 AM and 7 PM. If you select exact time delivery, a small premium
                charge will be applied. We ensure flowers are delivered in a fresh state in premium packaging.</p>
        </div>

        <!-- REVIEWS -->
        <div class="reviews-container" id="reviews">
            <h2 class="section-title">Reviews</h2>

            <div class="review-stats" id="reviewStats">
                <!-- Dynamically populated -->
                <div class="score-box">
                    <h1 id="avgRating">0.0</h1>
                    <p class="stars" id="avgStars">☆☆☆☆☆</p>
                    <span id="reviewCountText">Based on 0 reviews</span>
                </div>
                <div class="bar-chart" id="barChart">
                    <!-- Bars automatically handled by JS -->
                </div>
            </div>

            <div style="text-align: right; margin-bottom: 20px;">
                <button class="write-review-btn" onclick="toggleReviewForm()">Write a Review</button>
            </div>

            <div id="reviewFormContainer">
                <h3>Share Your Experience</h3>
                <form id="reviewForm">
                    <div class="rating-input">
                        <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
                        <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                        <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                        <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                        <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                    </div>
                    <textarea name="review_text" id="reviewText" placeholder="Write your review here..." required></textarea>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn-submit-review">Submit Review</button>
                        <button type="button" class="btn-cancel" onclick="toggleReviewForm()" style="background:#eee; color:#333; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">Cancel</button>
                    </div>
                </form>
            </div>

            <div class="reviews-grid" id="reviewsGrid">
                <!-- Dynamically populated by JS from Database -->
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <button class="view-more-btn" id="viewMoreBtn" onclick="loadMoreReviews()" style="display:none;">View More</button>
            </div>
        </div>
    </div>

    <!-- RECOMMENDED -->
    <div class="recommended-section">
        <h2 class="section-title" style="text-align: center;">Recommended For You</h2>
        <div class="carousel-container">
            <button class="carousel-btn left-btn" onclick="scrollCarousel(-1)">&#10094;</button>
            <div class="rec-grid" id="recGrid">
                <!-- Dynamically populated by JS -->
            </div>
            <button class="carousel-btn right-btn" onclick="scrollCarousel(1)">&#10095;</button>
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

    <script>
        // Gallery Thumbnail swap
        function changeImage(element) {
            document.getElementById('mainProductImg').src = element.src;
            let thumbs = document.querySelectorAll('.thumbnail-list img');
            thumbs.forEach(t => t.classList.remove('active'));
            element.classList.add('active');
        }

        // Variant selection
        function selectVariant(box, price) {
            let boxes = document.querySelectorAll('.variant-box');
            boxes.forEach(b => b.classList.remove('active'));
            box.classList.add('active');
            let radio = box.querySelector('input[type="radio"]');
            radio.checked = true;
            document.getElementById('displayPrice').innerText = 'INR ' + price;
            
            // Set global variant states so buttons can safely read them on click
            window.selectedVariantPrice = price;
            window.selectedVariantName = box.querySelector('.v-title h4').innerText;
        }

        // Tabs
        function openTab(tabName, event) {
            let i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            event.currentTarget.className += " active";
        }

        // Carousel Scroll
        function scrollCarousel(direction) {
            const grid = document.getElementById('recGrid');
            const scrollAmount = 300;

            // Loop back logic
            if (direction === 1 && grid.scrollLeft + grid.clientWidth >= grid.scrollWidth - 50) {
                grid.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                grid.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
            }
        }

        // Auto-scroll Carousel
        let carouselInterval = setInterval(() => scrollCarousel(1), 1000);
        const carouselContainer = document.querySelector('.carousel-container');
        carouselContainer.addEventListener('mouseenter', () => clearInterval(carouselInterval));
        carouselContainer.addEventListener('mouseleave', () => {
            carouselInterval = setInterval(() => scrollCarousel(1), 1000);
        });

        function toggleReviewForm() {
            if (!window.userSession || !window.userSession.isLoggedIn) {
                alert("Please login to write a review.");
                window.location.href = "login.php?redirect=" + encodeURIComponent(window.location.href);
                return;
            }
            const form = document.getElementById('reviewFormContainer');
            form.style.display = (form.style.display === 'block') ? 'none' : 'block';
        }

        let allReviews = [];
        let reviewsDisplayed = 0;

        async function fetchReviews() {
            try {
                const response = await fetch(`get_reviews.php?id=${productId}`);
                const data = await response.json();
                if (data.success) {
                    allReviews = data.reviews;
                    reviewsDisplayed = 0;
                    renderReviewsChunk();
                    updateReviewStats();
                }
            } catch (error) {
                console.error("Error fetching reviews:", error);
            }
        }

        function renderReviewsChunk() {
            const grid = document.getElementById('reviewsGrid');
            if (reviewsDisplayed === 0) grid.innerHTML = '';

            const chunk = allReviews.slice(reviewsDisplayed, reviewsDisplayed + 4);
            if (chunk.length === 0 && reviewsDisplayed === 0) {
                grid.innerHTML = '<p class="empty-reviews">No reviews yet. Be the first to review this product!</p>';
                return;
            }

            chunk.forEach(rev => {
                const colors = ["#198754", "#6c757d", "#dc3545", "#0d6efd", "#6f42c1", "#fd7e14"];
                const color = colors[rev.name.length % colors.length];
                const stars = "★".repeat(rev.rating) + "☆".repeat(5 - rev.rating);
                
                const card = document.createElement('div');
                card.className = 'review-card';
                card.innerHTML = `
                    <div class="review-header">
                        <div class="avatar" style="background: ${color};">${rev.initial}</div>
                        <div class="user-meta">
                            <h4>${rev.name}</h4>
                            <p class="stars">${stars}</p>
                            <small style="color:#999;">${rev.date}</small>
                        </div>
                        <span class="verified"><i class="fa fa-check"></i> Verified</span>
                    </div>
                    <p>${rev.text}</p>
                `;
                grid.appendChild(card);
            });

            reviewsDisplayed += chunk.length;
            const viewMoreBtn = document.getElementById('viewMoreBtn');
            if (allReviews.length > reviewsDisplayed) {
                viewMoreBtn.style.display = 'inline-block';
            } else {
                viewMoreBtn.style.display = 'none';
            }
        }

        function loadMoreReviews() {
            renderReviewsChunk();
        }

        function updateReviewStats() {
            const total = allReviews.length;
            const avgRatingEl = document.getElementById('avgRating');
            const avgStarsEl = document.getElementById('avgStars');
            const countText = document.getElementById('reviewCountText');
            const barChart = document.getElementById('barChart');

            if (total === 0) {
                avgRatingEl.innerText = "0.0";
                avgStarsEl.innerText = "☆☆☆☆☆";
                countText.innerText = "Based on 0 reviews";
                barChart.innerHTML = '';
                return;
            }

            const sum = allReviews.reduce((a, b) => a + b.rating, 0);
            const avg = (sum / total).toFixed(1);
            avgRatingEl.innerText = avg;
            
            const fullStars = Math.round(avg);
            avgStarsEl.innerText = "★".repeat(fullStars) + "☆".repeat(5 - fullStars);
            countText.innerText = `Based on ${total} verified reviews`;

            // Update Bar Chart
            let distribution = {5:0, 4:0, 3:0, 2:0, 1:0};
            allReviews.forEach(r => distribution[r.rating]++);

            barChart.innerHTML = '';
            for (let i = 5; i >= 1; i--) {
                const count = distribution[i];
                const percentage = (count / total) * 100;
                barChart.innerHTML += `
                    <div class="bar-row"><span>${i} ★</span>
                        <div class="bar-bg">
                            <div class="bar-fill" style="width:${percentage}%"></div>
                        </div><span>${count}</span>
                    </div>
                `;
            }
        }

        document.getElementById('reviewForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.append('product_id', productId);

            const rating = formData.get('rating');
            if (!rating) {
                alert("Please select a rating!");
                return;
            }

            try {
                const response = await fetch('submit_review.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    alert("Thank you for your review!");
                    this.reset();
                    toggleReviewForm();
                    fetchReviews(); // Refresh reviews
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error("Error submitting review:", error);
                alert("An error occurred. Please try again later.");
            }
        });

        // window.productId already initialized at the top 
        const productId = window.productId;
        if (!productId) {
            window.location.href = "product.php";
        }

        // Populate Recommended Carousel Dynamically
        function populateRecommended() {
            const recGrid = document.getElementById('recGrid');
            recGrid.innerHTML = '';
            // Just show first 8 products for recommendation
            Object.keys(productsData).slice(0, 8).forEach(key => {
                let data = productsData[key];
                recGrid.innerHTML += `
                    <div class="rec-card">
                        <a href="product-details.php?id=${key}"><img src="${data.images[0]}" alt="${data.title}"></a>
                        <div class="rec-info">
                            <h5>${data.title}</h5>
                            <p>INR ${data.price}</p>
                        </div>
                    </div>
                `;
            });
        }
        populateRecommended();

        // Initialize Page Information
        if (productId && productsData[productId]) {
            const data = productsData[productId];

            // Update Page Title
            document.title = data.title + " - Rosery Hub";

            // Update Breadcrumb Span
            const breadcrumbSpan = document.querySelector('.breadcrumb span');
            if (breadcrumbSpan) breadcrumbSpan.innerText = data.title;

            // Update Product Info
            document.querySelector('.product-title').innerText = data.title;
            document.getElementById('displayPrice').innerText = 'INR ' + data.price;

            // Update Description and Care Guide Tabs
            document.querySelector('#Description p').innerText = data.desc;
            const careUl = document.querySelector('#CareGuide ul');
            if (careUl) {
                const careItems = data.care.split('. ');
                careUl.innerHTML = careItems.map(item => `<li>${item}${item.endsWith('.') ? '' : '.'}</li>`).join('');
            }

            // Update Gallery
            const mainImg = document.getElementById('mainProductImg');
            if (mainImg) mainImg.src = data.images[0];

            const thumbs = document.querySelectorAll('.thumbnail-list img');
            thumbs.forEach((img, index) => {
                if (data.images[index]) {
                    img.src = data.images[index];
                    img.style.display = 'block';
                } else {
                    img.style.display = 'none';
                }
            });

            // Update Variants
            const variants = document.querySelectorAll('.variant-box');
            if (variants.length >= 3) {
                // Classic
                variants[0].querySelector('p').innerText = 'INR ' + data.price;
                variants[0].setAttribute('onclick', `selectVariant(this, ${data.price})`);
                variants[0].querySelector('small').innerText = `Bouquet of 12 ${data.title.split(' Bouquet')[0]} with Green fillers in premium wrapping.`;

                // Deluxe
                const deluxePrice = Math.floor(data.price * 1.5);
                variants[1].querySelector('p').innerText = 'INR ' + deluxePrice;
                variants[1].setAttribute('onclick', `selectVariant(this, ${deluxePrice})`);
                variants[1].querySelector('small').innerText = `Bouquet of 24 ${data.title.split(' Bouquet')[0]} with Green fillers and extra net wrapping.`;

                // Premium
                const premiumPrice = data.price * 2;
                variants[2].querySelector('p').innerText = 'INR ' + premiumPrice;
                variants[2].setAttribute('onclick', `selectVariant(this, ${premiumPrice})`);
                variants[2].querySelector('small').innerText = `Grand Bouquet of 36 ${data.title.split(' Bouquet')[0]} with premium net and ribbon finish.`;
                
                // Initialize default variant globals
                selectVariant(variants[0], data.price);
            }

            // Local Storage Tracking
            let history = JSON.parse(localStorage.getItem('roseryHistory')) || [];
            history = history.filter(item => item.id !== productId);
            history.unshift({
                id: productId,
                title: data.title,
                price: data.price,
                img: data.images[0],
                pidHash: '#' + (Math.abs(productId.split('').reduce((a, b) => { a = ((a << 5) - a) + b.charCodeAt(0); return a & a }, 0)) % 90000 + 10000)
            });
            if (history.length > 10) history.length = 10;
            localStorage.setItem('roseryHistory', JSON.stringify(history));
        } else if (productId) {
            // If product not found, fallback to first product or error message
            console.error("Product not found:", productId);
        }

        fetchReviews();
        populatePanel();

    </script>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
</body>

</html>