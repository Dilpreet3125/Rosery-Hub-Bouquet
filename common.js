// COMMON UTILITIES FOR ROSERY HUB

// window.productsData is now dynamically injected from PHP database backend
// Ensure that the PHP script injects it into <head> before this file is loaded.
if (typeof window.productsData === 'undefined') {
    window.productsData = {};
}

// --- NEW addToCart helper ---
function addToCart(productId, variantName = 'Classic', variantPrice = null) {
    let cart = JSON.parse(localStorage.getItem('roseryCart')) || [];
    
    // Auto-migrate old string formats and ensure qty is set
    cart = cart.map(item => {
        if (typeof item === 'string') {
            return {id: item, variant: 'Classic', price: window.productsData[item] ? parseInt(window.productsData[item].price) : 999, qty: 1};
        }
        if (!item.qty) item.qty = 1;
        return item;
    });

    if (productId) {
        if (!variantPrice && window.productsData && window.productsData[productId]) {
            variantPrice = parseInt(window.productsData[productId].price);
        }
        
        // Group identical items
        let matchingItem = cart.find(i => i.id === productId && i.variant === variantName);
        if (matchingItem) {
            matchingItem.qty += 1;
        } else {
            cart.push({id: productId, variant: variantName, price: variantPrice, qty: 1});
        }
    }

    localStorage.setItem('roseryCart', JSON.stringify(cart));

    // Calculate new count based on qty sum
    let cartCount = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
    localStorage.setItem('cartCount', cartCount.toString());

    // Redirect to cart.php
    window.location.href = 'cart.php';
}

// 1. Authentication Status
function isLoggedIn() {
    return window.userSession && window.userSession.isLoggedIn === true;
}

function getUserName() {
    return (window.userSession && window.userSession.userName) || 'User';
}

function getUserEmail() {
    return (window.userSession && window.userSession.userEmail) || '';
}

function getUserId() {
    return (window.userSession && window.userSession.userId) || '';
}

function getUserPhone() {
    return (window.userSession && window.userSession.userPhone) || '';
}

function logout() {
    // Rely exclusively on backend logout
    window.location.href = 'logout.php';
}

// 2. Wishlist Management
function getWishlist() {
    return JSON.parse(localStorage.getItem('roseryWishlist')) || [];
}

function toggleWishlist(productId, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    if (!isLoggedIn()) {
        window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.href);
        return;
    }

    let wishlist = getWishlist();
    const index = wishlist.indexOf(productId);

    if (index === -1) {
        wishlist.push(productId);
        alert('Added to Wishlist!');
    } else {
        wishlist.splice(index, 1);
        alert('Removed from Wishlist');
    }

    localStorage.setItem('roseryWishlist', JSON.stringify(wishlist));
    updateWishlistUI();
}

function updateWishlistUI() {
    const wishlist = getWishlist();

    // Update all heart icons on the page
    document.querySelectorAll('.heart-btn, #wishlistBtn').forEach(btn => {
        const icon = btn.querySelector('i');
        // If it's the product details page, we use the global productId
        // If it's the product catalog, we might need data-id attributes
        let id = btn.getAttribute('data-id');
        if (!id && typeof productId !== 'undefined') id = productId;

        if (id) {
            if (wishlist.includes(id)) {
                icon.className = 'fa fa-heart';
                btn.classList.add('active');
            } else {
                icon.className = 'fa fa-heart-o';
                btn.classList.remove('active');
            }
        }
    });
}

// 3. Protected Actions (Login Required)
function protectedAction(action, event, productId, variantName = 'Classic', variantPrice = null) {
    if (event) event.preventDefault();

    if (action === 'buy') {
        let cart = JSON.parse(localStorage.getItem('roseryCart')) || [];
        cart = cart.map(item => {
            if (typeof item === 'string') {
                return {id: item, variant: 'Classic', price: window.productsData[item] ? parseInt(window.productsData[item].price) : 999, qty: 1};
            }
            if (!item.qty) item.qty = 1;
            return item;
        });
        
        if (!variantPrice && window.productsData && window.productsData[productId]) {
            variantPrice = parseInt(window.productsData[productId].price);
        }
        if (productId) {
            let matchingItem = cart.find(i => i.id === productId && i.variant === variantName);
            if (matchingItem) {
                matchingItem.qty += 1;
            } else {
                cart.push({id: productId, variant: variantName, price: variantPrice, qty: 1});
            }
            localStorage.setItem('roseryCart', JSON.stringify(cart));
            let cartCount = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
            localStorage.setItem('cartCount', cartCount.toString());
        }

        window.location.href = 'checkout.php';
        return;
    }

    if (!isLoggedIn() && action !== 'cart') {
        openLoginModal();
        return;
    }

    if (action === 'cart') {
        addToCart(productId, variantName, variantPrice);
    }
}

// 4. Navbar Logic
function updateNavbar() {
    const authLink = document.querySelector('#authLink');
    if (authLink) {
        if (isLoggedIn()) {
            const userName = getUserName();
            const userEmail = getUserEmail();
            const initial = userName.charAt(0).toUpperCase();

            const profileHtml = `
                <div class="profile-dropdown-wrapper" id="profileDropdownWrapper">
                    <div class="profile-trigger" onclick="toggleProfileDropdown(event)">
                        <div class="profile-avatar">${initial}</div>
                        <i class="fa fa-caret-down"></i>
                    </div>
                    <div class="profile-dropdown-menu" id="profileDropdownMenu">
                        <div class="profile-header">
                            <h4>${userName}</h4>
                            <p>${userEmail}</p>
                        </div>
                        <ul class="profile-menu-links">
                            <li><a href="profile.php"><ion-icon name="person"></ion-icon> My Profile</a></li>
                            <li><a href="profile.php?view=orders"><ion-icon name="cube"></ion-icon> My Orders</a></li>
                            <li><a href="#" onclick="showPersonalDetails(event)"><ion-icon name="document-text"></ion-icon> Personal Details</a></li>
                            <li class="logout-link"><a href="#" onclick="logout(); return false;"><ion-icon name="log-out"></ion-icon> Logout</a></li>
                        </ul>
                    </div>
                </div>
            `;
            authLink.outerHTML = profileHtml;
        } else {
            authLink.innerHTML = '<ion-icon name="person-circle-outline"></ion-icon>';
            authLink.href = 'login.php?redirect=' + encodeURIComponent(window.location.href);
            authLink.title = 'Login';
            authLink.onclick = null;
        }
    }

    // Update Cart Badge from hypothetical storage
    const cartCount = localStorage.getItem('cartCount') || '0';
    const badge = document.querySelector('.cart-badge');
    if (badge) {
        badge.innerText = cartCount;
        if (cartCount === '0') {
            badge.classList.add('hidden');
        } else {
            badge.classList.remove('hidden');
        }
    }

    // Update Cart Links
    document.querySelectorAll('.cart-icon').forEach(link => {
        link.href = 'cart.php';
    });
}

function showPersonalDetails(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    // Close dropdown first
    const menu = document.getElementById('profileDropdownMenu');
    if (menu) menu.classList.remove('active');

    if (document.getElementById('pdModalOverlay')) {
        document.getElementById('pdModalOverlay').classList.add('active');
        return;
    }

    const userName = getUserName();
    const userEmail = getUserEmail();
    const userId = getUserId();
    const userPhone = getUserPhone();

    const modalHtml = `
    <div class="personal-details-modal-overlay active" id="pdModalOverlay">
        <div class="personal-details-card">
            <div class="pd-header">
                <h2>Personal Details</h2>
                <button class="pd-close-btn" onclick="closePersonalDetails()">&times;</button>
            </div>
            <div class="pd-body">
                <div class="pd-detail-row">
                    <label>Full Name</label>
                    <div class="pd-value">${userName}</div>
                </div>
                <div class="pd-detail-row">
                    <label>Email Address</label>
                    <div class="pd-value">${userEmail}</div>
                </div>
                <div class="pd-detail-row">
                    <label>Phone Number</label>
                    <div class="pd-value">${userPhone}</div>
                </div>
            </div>
        </div>
    </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Close on overlay click
    document.getElementById('pdModalOverlay').addEventListener('click', (e) => {
        if (e.target.id === 'pdModalOverlay') closePersonalDetails();
    });
}

function closePersonalDetails() {
    const modal = document.getElementById('pdModalOverlay');
    if (modal) {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.remove();
        }, 300);
    }
}

function toggleProfileDropdown(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    const menu = document.getElementById('profileDropdownMenu');
    if (menu) {
        menu.classList.toggle('active');
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const wrapper = document.getElementById('profileDropdownWrapper');
    const menu = document.getElementById('profileDropdownMenu');
    if (wrapper && menu && !wrapper.contains(event.target)) {
        menu.classList.remove('active');
    }
});

// 5. Global Search Logic
function handleLiveSearch(event) {
    const input = event.target;
    const query = input.value.toLowerCase().trim();
    const suggestionsBox = document.getElementById('searchSuggestions');

    if (query.length < 1) {
        suggestionsBox.style.display = 'none';
        return;
    }

    suggestionsBox.innerHTML = '';
    let matches = 0;

    for (const [key, data] of Object.entries(window.productsData)) {
        if (data.title.toLowerCase().includes(query) || key.includes(query)) {
            matches++;
            const item = document.createElement('div');
            item.className = 'search-suggestion-item';
            item.style.cursor = 'pointer';

            item.onmousedown = function (e) {
                if (e) e.preventDefault();
                input.value = data.title;
                suggestionsBox.style.display = 'none';
                input.focus(); // Keep focus after clicking
            };

            item.innerHTML = `
                <img src="${data.images[0]}" class="search-suggestion-img" alt="${data.title}">
                <div class="search-suggestion-info">
                    <span class="search-suggestion-title">${data.title}</span>
                    <span class="search-suggestion-price">INR ${data.price}</span>
                </div>
            `;
            suggestionsBox.appendChild(item);
        }
    }

    if (matches > 0) {
        suggestionsBox.style.display = 'flex';
    } else {
        suggestionsBox.style.display = 'none';
    }

    if (event.key === 'Enter') {
        executeSearch();
    }
}

function showSearchSuggestions() {
    const input = document.getElementById('liveSearchInput');
    if (input && input.value.trim().length > 0) {
        document.getElementById('searchSuggestions').style.display = 'flex';
    }
}

function hideSearchSuggestions() {
    const box = document.getElementById('searchSuggestions');
    if (box) box.style.display = 'none';
}

function executeSearch() {
    const query = document.getElementById('liveSearchInput').value.toLowerCase().trim();
    for (const [key, data] of Object.entries(window.productsData)) {
        if (data.title.toLowerCase().includes(query) || key.includes(query)) {
            window.location.href = 'product-details.php?id=' + key;
            return;
        }
    }
    if (query) window.location.href = 'product.php';
}

function toggleWishlistModal(event) {
    if (event) event.preventDefault();
    if (!isLoggedIn()) {
        window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.href);
        return;
    }
    window.location.href = 'wishlist.php';
}

function toggleMobileMenu() {
    const nav = document.querySelector('.nav-links');
    if (nav.style.display === 'flex') {
        nav.style.display = 'none';
    } else {
        nav.style.display = 'flex';
        nav.style.flexDirection = 'column';
        nav.style.position = 'absolute';
        nav.style.top = '100%';
        nav.style.left = '0';
        nav.style.width = '100%';
        nav.style.background = 'white';
        nav.style.padding = '20px';
        nav.style.boxShadow = '0 10px 20px rgba(0,0,0,0.1)';
    }
}

// 6. Scroll Effect
window.onscroll = function () {
    const header = document.getElementById('mainHeader');
    if (window.pageYOffset > 50) {
        header.classList.add('header-scrolled');
    } else {
        header.classList.remove('header-scrolled');
    }
};

// 7. Dynamic Product Filtering
function initProductFilters() {
    if (!window.location.pathname.includes('product.php')) return;

    const urlParams = new URLSearchParams(window.location.search);
    const filter = urlParams.get('filter');

    if (filter === 'bestsellers') {
        const heading = document.querySelector('.section-heading');
        if (heading) heading.innerHTML = 'Best Sellers <span class="sh-accent">Collection</span>';

        // Define best seller subset
        const allowedIds = ['red', 'pink', 'heart', 'lavender', 'blue', 'white'];

        document.querySelectorAll('.product-card').forEach(card => {
            const heartBtn = card.querySelector('.heart-btn');
            if (heartBtn) {
                const id = heartBtn.getAttribute('data-id');
                if (!allowedIds.includes(id)) {
                    card.style.display = 'none';
                }
            }
        });
    }
}

// Init
document.addEventListener('DOMContentLoaded', () => {
    updateNavbar();
    updateWishlistUI();
    initProductFilters();
    initCardCarousels();
    injectLoginModal();
});

// 7a. Premium Login Modal Logic
function injectLoginModal() {
    if (document.getElementById('loginModalOverlay')) return;

    const modalHtml = `
    <div class="login-modal-overlay" id="loginModalOverlay">
        <div class="login-modal-container">
            <button class="login-modal-close" onclick="closeLoginModal()">&times;</button>
            <div class="login-modal-left">
                <div class="overlay-text">
                    <h3 style="font-size: 24px; margin-bottom: 10px;">Welcome Back!</h3>
                    <p style="font-size: 14px; opacity: 0.9;">Sign in to track your orders and manage your floral favorites.</p>
                </div>
            </div>
            <div class="login-modal-right">
                <h2>Hello!</h2>
                <p>Please login to place order</p>
                
                <div class="login-form-group">
                    <i class="fa fa-envelope-o"></i>
                    <input type="email" id="modalEmail" placeholder="Email" required>
                </div>
                
                <button class="btn-continue" onclick="handleModalLogin()">CONTINUE</button>
                
                <div class="login-divider">Or, Login with</div>
                
                <button class="btn-google" onclick="handleModalLogin()">
                    <i class="fa fa-google"></i> Google
                </button>
                
                <div class="login-footer">
                    By continuing I agree to Rosery Hub\'s <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                </div>
            </div>
        </div>
    </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Close on overlay click
    document.getElementById('loginModalOverlay').addEventListener('click', (e) => {
        if (e.target.id === 'loginModalOverlay') closeLoginModal();
    });
}

function openLoginModal() {
    window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.href);
}

function closeLoginModal() {
    const modal = document.getElementById('loginModalOverlay');
    if (modal) {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 300);
    }
}

function handleModalLogin() {
    const email = document.getElementById('modalEmail').value;
    if (email || event.currentTarget.classList.contains('btn-google')) {
        localStorage.setItem('isLoggedIn', 'true');
        location.reload();
    } else {
        alert('Please enter a valid email address');
    }
}

// 8. Auto-Hover Carousels for Product Cards
function initCardCarousels() {
    if (typeof productsData === 'undefined') return;

    document.querySelectorAll('.product-card').forEach(card => {
        const heartBtn = card.querySelector('.heart-btn');
        if (!heartBtn) return;

        const id = heartBtn.getAttribute('data-id');
        if (!id || !productsData[id] || !productsData[id].images || productsData[id].images.length <= 1) return;

        const imgContainer = card.querySelector('.img-container');
        if (!imgContainer) return;

        const aTag = imgContainer.querySelector('a');
        if (!aTag) return;

        const originalImg = aTag.querySelector('img');
        if (!originalImg) return;

        // Create carousel container
        const carousel = document.createElement('div');
        carousel.className = 'card-carousel';

        const images = productsData[id].images;
        images.forEach((src, index) => {
            const img = document.createElement('img');
            img.src = src;
            img.className = 'card-slide' + (index === 0 ? ' active' : '');
            carousel.appendChild(img);
        });

        // Swap the original image with our new carousel container
        aTag.replaceChild(carousel, originalImg);

        // Hover Logic
        let intervalId;
        let currentIndex = 0;
        const slides = carousel.querySelectorAll('.card-slide');

        card.addEventListener('mouseenter', () => {
            clearInterval(intervalId);
            // Quick crossfade to slide 1 immediately to feel responsive
            slides[currentIndex].classList.remove('active');
            currentIndex = 1 % slides.length;
            slides[currentIndex].classList.add('active');

            intervalId = setInterval(() => {
                slides[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % slides.length;
                slides[currentIndex].classList.add('active');
            }, 1400); // Wait 1.4 seconds before continuing
        });

        card.addEventListener('mouseleave', () => {
            clearInterval(intervalId);
            if (currentIndex !== 0) {
                slides[currentIndex].classList.remove('active');
                currentIndex = 0;
                slides[0].classList.add('active');
            }
        });
    });
}

// 9. Recently Viewed Global Logic
function toggleRecentlyViewed() {
    const rp = document.getElementById('recentPanel');
    if (rp) rp.classList.toggle('open');
}

function populatePanel() {
    const content = document.getElementById('recentContent');
    if (!content) return;
    const history = JSON.parse(localStorage.getItem('roseryHistory')) || [];

    if (history.length === 0) {
        content.innerHTML = '<p style="text-align:center; color:#888; margin-top:50px;">You have no recently viewed products.</p>';
        return;
    }

    content.innerHTML = '';
    history.forEach(item => {
        content.innerHTML += `
            <div class="recent-item">
                <div class="recent-item-img">
                    <img src="${item.img}" alt="${item.title}">
                </div>
                <div class="recent-item-info">
                    <h4>${item.title}</h4>
                    <div class="pid">Product ID: ${item.pidHash}</div>
                    <div class="price">Price: INR ${item.price}</div>
                    <button class="recent-buy-btn" onclick="window.location='product-details.php?id=${item.id}'">Buy Now</button>
                </div>
            </div>
        `;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    // If we're not on product-details where it gets manually called after data load, auto-call it globally
    if (!window.location.href.includes('product-details.php')) {
        populatePanel();
    }
    initSearchPlaceholder();
});

// 10. Typewriter Effect for Search Placeholder
function initSearchPlaceholder() {
    const input = document.getElementById('liveSearchInput');
    if (!input) return;

    const phrases = ["Red Roses...", "Pink Bouquets...", "Lavender...", "Yellow ...", "White Purity roses...", "Classic Bouquets..."];
    let phraseIndex = 0;
    let charIndex = 0;
    let isDeleting = false;

    function typeWriter() {
        if (!input) return;

        // Pause animation if user is focused/typing
        if (document.activeElement === input || input.value.length > 0) {
            input.setAttribute('placeholder', "Search Flowers...");
            setTimeout(typeWriter, 2000);
            return;
        }

        const currentPhrase = phrases[phraseIndex];

        if (isDeleting) {
            input.setAttribute('placeholder', currentPhrase.substring(0, charIndex - 1));
            charIndex--;
        } else {
            input.setAttribute('placeholder', currentPhrase.substring(0, charIndex + 1));
            charIndex++;
        }

        let typeSpeed = isDeleting ? 40 : 100;

        if (!isDeleting && charIndex === currentPhrase.length) {
            typeSpeed = 2000; // Pause when phrase is fully typed
            isDeleting = true;
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            phraseIndex = (phraseIndex + 1) % phrases.length;
            typeSpeed = 400; // Pause before typing next phrase
        }

        setTimeout(typeWriter, typeSpeed);
    }

    setTimeout(typeWriter, 1500);
}
function toggleMobileMenu() {
    const navLinks = document.querySelector('.nav-links');
    if (navLinks) {
        navLinks.classList.toggle('mobile-active');
        // Prevent body scroll when menu is open
        if (navLinks.classList.contains('mobile-active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }
}
