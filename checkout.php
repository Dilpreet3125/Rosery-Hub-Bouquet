<?php
session_start();
require_once 'db.php';

// Prevent access if not logged in
if (!isset($_SESSION['isLoggedIn']) || !$_SESSION['isLoggedIn']) {
    header('Location: login.php?redirect=' . urlencode('checkout.php'));
    exit();
}

$userId = $_SESSION['userId'] ?? '';

$stmtGetAddress = $conn->prepare("SELECT * FROM saved_addresses WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$stmtGetAddress->bind_param("s", $userId);
$stmtGetAddress->execute();
$savedAddress = $stmtGetAddress->get_result()->fetch_assoc();

if (!$savedAddress) {
    $stmtUser = $conn->prepare("SELECT name, email, phone FROM users WHERE user_id = ?");
    $stmtUser->bind_param("s", $userId);
    $stmtUser->execute();
    $userData = $stmtUser->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? 'Mr.';
    $recipient_name = trim($_POST['recipient_name'] ?? '');
    $street_address = trim($_POST['street_address'] ?? '');
    $house_apartment = trim($_POST['house_apartment'] ?? '');
    $pincode = trim($_POST['pincode'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? 'Punjab');
    $phone = trim($_POST['phone'] ?? '');
    $alternate_phone = trim($_POST['alternate_phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address_type = $_POST['address_type'] ?? 'Home';
    $address_tag = trim($_POST['address_tag'] ?? '');
    $special_message = trim($_POST['special_message'] ?? '');
    $delivery_date = trim($_POST['delivery_date'] ?? '');
    $handling_fee = 25.00;
    $cart_json = $_POST['cart_json'] ?? '';
    $cart_items = json_decode($cart_json, true) ?: [];
    
    // BACKEND PRICE VALIDATION & RECALCULATION
    $recalculated_subtotal = 0;
    $products_res = $conn->query("SELECT product_slug, price FROM products");
    $db_prices = [];
    while($p = $products_res->fetch_assoc()) {
        $db_prices[$p['product_slug']] = (float)$p['price'];
    }

    foreach($cart_items as $item) {
        $slug = is_array($item) ? ($item['id'] ?? '') : $item;
        $qty = is_array($item) ? ($item['qty'] ?? 1) : 1;
        $price = $db_prices[$slug] ?? 0;
        $recalculated_subtotal += ($price * $qty);
    }

    $handling_fee = 25.00;
    $delivery_charge = ($recalculated_subtotal > 999 || $recalculated_subtotal == 0) ? 0 : 49;
    $final_verified_total = $recalculated_subtotal + $handling_fee + $delivery_charge;

    $payment_method = $_POST['payment_method'] ?? 'Cash on Delivery';
    $status = 'Pending';

    // Insert order into DB
    $stmt = $conn->prepare("INSERT INTO orders (user_id, title, recipient_name, street_address, house_apartment, pincode, city, state, phone, alternate_phone, email, address_type, address_tag, special_message, delivery_date, handling_fee, cart_json, total_amount, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssssssssdss", $userId, $title, $recipient_name, $street_address, $house_apartment, $pincode, $city, $state, $phone, $alternate_phone, $email, $address_type, $address_tag, $special_message, $delivery_date, $handling_fee, $cart_json, $final_verified_total, $payment_method, $status);

    if ($stmt->execute()) {
        $real_order_id = $conn->insert_id;
        $order_display = 'RH-' . str_pad($real_order_id, 6, "0", STR_PAD_LEFT);
        
        if (isset($_POST['save_address']) && $_POST['save_address'] == '1') {
            $stmt_addr = $conn->prepare("INSERT INTO saved_addresses (user_id, title, recipient_name, street_address, house_apartment, pincode, city, state, phone, alternate_phone, email, address_type, address_tag) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt_addr->bind_param("sssssssssssss", $userId, $title, $recipient_name, $street_address, $house_apartment, $pincode, $city, $state, $phone, $alternate_phone, $email, $address_type, $address_tag);
            $stmt_addr->execute();
        }
        header('Location: thanku.php?order=' . urlencode($order_display) . '&payment=' . urlencode($payment_method));
        exit();
    } else {
        $error = "Error saving delivery details! Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delivery Details - Rosery Hub</title>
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
    <script src="common.js?v=3.5"></script>
</head>

<body style="background: url('images/bb.jpg') no-repeat center center fixed; background-size: cover;">

    <!-- STICKY NAVBAR -->
    <header class="premium-header" id="mainHeader">
        <nav class="main-nav">
            <div class="nav-left">
                <a href="index.php" class="brand-logo-nav">Rosery<span>Hub</span></a>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.php">Collection</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="nav-right">
                <a href="login.php" id="authLink" class="nav-action-link"><ion-icon
                        name="person-circle-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link"><ion-icon name="cart-outline"></ion-icon><span
                        class="cart-badge hidden" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>

    <div class="checkout-layout">
        <!-- STEP 1: DELIVERY DETAILS -->
        <div class="checkout-wrapper checkout-left" id="checkoutLeft">
            <h2 class="checkout-title">Delivery Details</h2>

            <?php if (isset($error)): ?>
                <div style="color: #d32f2f; margin-bottom: 20px; font-weight: bold;"><?php echo $error; ?></div>
            <?php endif; ?>

            <form id="checkoutForm" method="POST" action="checkout.php">
                <!-- Hidden inputs mapped from local storage to submit order details properly -->
                <input type="hidden" name="cart_json" id="cartJsonInput">
                <input type="hidden" name="total_amount" id="cartTotalInput">
                <input type="hidden" name="payment_method" id="paymentMethodInput" value="Cash on Delivery">

                <div class="form-group">
                    <label style="font-weight: bold; color: #111; font-size: 15px;">Select Delivery Date & Time
                        *</label>
                    <div style="display: flex; gap: 15px; margin-top: 8px;">
                        <input type="date" name="delivery_date" min="<?= date('Y-m-d') ?>" required style="flex:1;">
                        <select name="delivery_time" required style="flex:1;">
                            <option value="9am - 1pm">9am - 1pm</option>
                            <option value="1pm - 5pm">1pm - 5pm</option>
                            <option value="5pm - 9pm">5pm - 9pm</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex: 0.3;">
                        <label>Title *</label>
                        <select name="title" required>
                            <?php $t = $savedAddress['title'] ?? 'Mr.'; ?>
                            <option value="Mr." <?= $t == 'Mr.' ? 'selected' : '' ?>>Mr.</option>
                            <option value="Ms." <?= $t == 'Ms.' ? 'selected' : '' ?>>Ms.</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Recipient Full Name*</label>
                        <input type="text" name="recipient_name" placeholder="First Name & Last Name"
                            value="<?= htmlspecialchars($savedAddress['recipient_name'] ?? ($userData['name'] ?? '')) ?>"
                            required>
                    </div>
                </div>



                <div class="form-group">
                    <label>Street Address*</label>
                    <input type="text" name="street_address" placeholder="Building / Area / Locality"
                        value="<?= htmlspecialchars($savedAddress['street_address'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>House/Apartment*</label>
                    <input type="text" name="house_apartment" placeholder="Flat No. / Floor / Unit No"
                        value="<?= htmlspecialchars($savedAddress['house_apartment'] ?? '') ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Pincode*</label>
                        <input type="text" name="pincode" placeholder="e.g. 144001"
                            value="<?= htmlspecialchars($savedAddress['pincode'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>City*</label>
                        <input type="text" name="city" placeholder="e.g. Jalandhar"
                            value="<?= htmlspecialchars($savedAddress['city'] ?? '') ?>" required>
                    </div>
                </div>


                <div class="form-group">
                    <label>Recipient Mobile Number *</label>
                    <div class="phone-input-group">
                        <span>🇮🇳 +91</span>
                        <input type="tel" name="phone" placeholder="Mobile Number"
                            value="<?= htmlspecialchars($savedAddress['phone'] ?? ($userData['phone'] ?? '')) ?>"
                            required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Recipient Alternate Number (Optional)</label>
                    <div class="phone-input-group">
                        <span>🇮🇳 +91</span>
                        <input type="tel" name="alternate_phone" placeholder="Alternate Mobile No."
                            value="<?= htmlspecialchars($savedAddress['alternate_phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Recipient Email Id (Optional)</label>
                    <input type="email" name="email" placeholder="Recipient Email ID"
                        value="<?= htmlspecialchars($savedAddress['email'] ?? ($userData['email'] ?? '')) ?>">
                </div>

                <div class="form-group">
                    <label>Recipient Address Type</label>
                    <div class="radio-group" style="display:flex; gap: 20px; align-items:center; margin-top: 10px;">
                        <?php $at = $savedAddress['address_type'] ?? 'Home'; ?>
                        <label style="font-weight:normal; display:flex; gap:5px; align-items:center;"><input
                                type="radio" name="address_type" value="Home" <?= $at == 'Home' ? 'checked' : '' ?>>
                            Home</label>
                        <label style="font-weight:normal; display:flex; gap:5px; align-items:center;"><input
                                type="radio" name="address_type" value="Office" <?= $at == 'Office' ? 'checked' : '' ?>>
                            Office</label>
                        <label style="font-weight:normal; display:flex; gap:5px; align-items:center;"><input
                                type="radio" name="address_type" value="Other" <?= $at == 'Other' ? 'checked' : '' ?>>
                            Other</label>
                    </div>
                </div>



                <div class="form-group checkbox-group" style="display:flex; gap:10px; align-items:center;">
                    <input type="checkbox" id="saveAdd" name="save_address" value="1" checked>
                    <label for="saveAdd" style="font-weight:normal; margin:0;">Save this address as <i
                            class="fa fa-home"></i> 'My Home'</label>
                </div>

                <!-- New Field Based on Request -->
                <div class="form-group">
                    <label>Special Message to Loved Ones (Optional)</label>
                    <textarea name="special_message" rows="3"
                        placeholder="Write any extra special message to make their day..."
                        style="width: 100%; padding: 14px 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; resize: vertical;"></textarea>
                </div>

                <button type="button" class="save-deliver-btn" onclick="goToSummary()">PROCEED TO ORDER SUMMARY</button>
        </div>

        <!-- STEP 2: ORDER SUMMARY -->
        <div class="checkout-wrapper checkout-right" id="checkoutRight"
            style="display:none; width: 100%; max-width: 600px; margin: 0 auto;">
            <div class="order-summary-header">
                <h2>Order Summary</h2>
                <span class="total-text">Total : ₹ <span id="summaryTotalTop">0</span></span>
            </div>

            <!-- Items injected here by javascript -->
            <div id="summaryItemsList"></div>

            <div class="billing-details-box">
                <h3>Billing Details</h3>
                <div class="billing-row">
                    <span>Total Item(s)</span>
                    <span id="summaryItemCount">0</span>
                </div>
                <div class="billing-row">
                    <span>Sub Total</span>
                    <span>₹ <span id="summarySubTotal">0</span></span>
                </div>
                <div class="billing-row">
                    <span>Delivery Charge</span>
                    <span id="summaryDeliveryCharge">₹ 0</span>
                </div>
                <div class="billing-row">
                    <span>Handling Fee</span>
                    <span>₹ 25</span>
                </div>
                <hr>
                <div class="billing-row grand-total">
                    <span>Total Amount :</span>
                    <span>₹ <span id="summaryGrandTotal">0</span></span>
                </div>
                <button type="button" class="save-deliver-btn" onclick="openPaymentModal()">PROCEED TO PAYMENT</button>
            </div>
        </div>
        </form>
    </div>

    <script>
        function updateCheckoutQty(index, delta) {
            let cart = JSON.parse(localStorage.getItem('roseryCart')) || [];
            if (cart[index]) {
                cart[index].qty = (cart[index].qty || 1) + delta;
                if (cart[index].qty < 1) cart[index].qty = 1;
                localStorage.setItem('roseryCart', JSON.stringify(cart));
                localStorage.setItem('cartCount', cart.reduce((s, i) => s + (i.qty || 1), 0).toString());
                renderCheckoutSummary();
                if(typeof updateNavbar === 'function') updateNavbar();
            }
        }

        function renderCheckoutSummary() {
            let cart = JSON.parse(localStorage.getItem('roseryCart')) || [];
            document.getElementById('cartJsonInput').value = JSON.stringify(cart);

            let total = 0;
            let cartCount = cart.reduce((sum, item) => sum + (item.qty || 1), 0);

            const summaryList = document.getElementById('summaryItemsList');
            summaryList.innerHTML = '';

            if (window.productsData) {
                cart.forEach((item, index) => {
                    let id = typeof item === 'string' ? item : item.id;
                    let variant = item.variant || 'Classic';
                    let qty = item.qty || 1;
                    
                    if (window.productsData[id]) {
                        let itemTotal = parseFloat(item.price || window.productsData[id].price);
                        total += (itemTotal * qty);

                        // Inject into summary
                        summaryList.innerHTML += `
                            <div class="summary-item">
                                <img src="${window.productsData[id].images[0]}" alt="${window.productsData[id].title}">
                                <div class="si-info">
                                    <div class="si-top">
                                        <h4>${window.productsData[id].title} (${variant})</h4>
                                        <p class="si-price">₹ ${itemTotal * qty}</p>
                                    </div>
                                    <div style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; width: fit-content; margin-top: 5px; margin-bottom: 5px;">
                                        <button type="button" onclick="updateCheckoutQty(${index}, -1)" style="background: #fff; border: none; padding: 2px 8px; cursor: pointer; font-size: 14px; color: #333; border-right: 1px solid #ddd;">-</button>
                                        <span style="padding: 2px 10px; font-weight: bold; font-size: 13px; background: #fafafa;">${qty}</span>
                                        <button type="button" onclick="updateCheckoutQty(${index}, 1)" style="background: #fff; border: none; padding: 2px 8px; cursor: pointer; font-size: 14px; color: #333; border-left: 1px solid #ddd;">+</button>
                                    </div>
                                    <div class="si-delivery-info">
                                        <i class="fa fa-info-circle"></i>
                                        Standard Delivery <span class="dy-date"></span>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                });
            } else {
                total = cart.reduce((sum, item) => sum + (item.qty || 1) * 999, 0);
            }

            let handlingFee = 25;
            let deliveryCharge = total > 999 ? 0 : 49;
            let grandTotal = total + handlingFee + deliveryCharge;

            document.getElementById('cartTotalInput').value = grandTotal.toString();

            document.getElementById('summaryTotalTop').innerText = grandTotal;
            document.getElementById('summarySubTotal').innerText = total;
            document.getElementById('summaryItemCount').innerText = cartCount;
            document.getElementById('summaryGrandTotal').innerText = grandTotal;

            if (deliveryCharge === 0) {
                document.getElementById('summaryDeliveryCharge').innerHTML = `<strike style="color:#aaa; font-size:12px;">₹ 49</strike> <span style="color:#28a745; font-weight:bold;">Free</span>`;
            } else {
                document.getElementById('summaryDeliveryCharge').innerText = `₹ ${deliveryCharge}`;
            }

            if(typeof window.updateDeliveryText === 'function') window.updateDeliveryText();
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateNavbar(); // Fills user profile dropdown
            
            const dateInput = document.querySelector('input[name="delivery_date"]');
            if (dateInput) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.min = today;
            }
            const timeSelect = document.querySelector('select[name="delivery_time"]');

            window.updateDeliveryText = function() {
                let text = '';
                if (dateInput && dateInput.value) {
                    const dateObj = new Date(dateInput.value);
                    text = "by " + dateObj.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
                }
                if (timeSelect && timeSelect.value) {
                    text += " between " + timeSelect.value;
                }
                document.querySelectorAll('.dy-date').forEach(el => el.innerText = text);
            };

            if(dateInput) dateInput.addEventListener('change', window.updateDeliveryText);
            if(timeSelect) timeSelect.addEventListener('change', window.updateDeliveryText);

            renderCheckoutSummary();
        });

        function goToSummary() {
            const form = document.getElementById('checkoutForm');
            if (form.reportValidity()) {
                document.getElementById('checkoutLeft').style.display = 'none';
                document.getElementById('checkoutRight').style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        // Payment Modal Logic
        function openPaymentModal() {
            document.getElementById('paymentModalOverlay').style.display = 'flex';
        }

        function closePaymentModal() {
            document.getElementById('paymentModalOverlay').style.display = 'none';
        }

        function selectPaymentMethod(element) {
            document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
            let radio = element.querySelector('input[type="radio"]');
            if(radio) radio.checked = true;
        }

        function processPayment() {
            // Get selected payment from modal
            const payRadios = document.getElementsByName('payMethod');
            let selectedVal = 'cod';
            for (const r of payRadios) {
                if (r.checked) {
                    selectedVal = r.value;
                    break;
                }
            }

            // Map to readable string
            const pMap = {
                'card': 'Credit / Debit Card',
                'upi': 'UPI (GPay/PhonePe)',
                'cod': 'Cash on Delivery'
            };
            document.getElementById('paymentMethodInput').value = pMap[selectedVal] || 'Cash on Delivery';

            const btn = document.getElementById('finalPayBtn');
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;
            setTimeout(() => {
                // Submit the original checkout form
                document.getElementById('checkoutForm').submit();
            }, 2000);
        }
    </script>

    <!-- Payment Modal HTML -->
    <div class="payment-modal-overlay" id="paymentModalOverlay">
        <div class="payment-modal">
            <div class="pm-header">
                <h2>Select Payment Method</h2>
                <button class="pm-close" onclick="closePaymentModal()">&times;</button>
            </div>
            <div class="pm-body">
                <div class="payment-option active" onclick="selectPaymentMethod(this)">
                    <div class="po-header">
                        <input type="radio" name="payMethod" value="card" checked>
                        <span><i class="fa fa-credit-card"></i> Credit / Debit Card</span>
                    </div>
                    <div class="po-details">
                        <input type="text" placeholder="Card Number" style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        <div style="display: flex; gap: 10px;">
                            <input type="text" placeholder="MM/YY" style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                            <input type="text" placeholder="CVV" style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                    </div>
                </div>
                
                <div class="payment-option" onclick="selectPaymentMethod(this)">
                    <div class="po-header">
                        <input type="radio" name="payMethod" value="upi">
                        <span><img src="https://cdn.iconscout.com/icon/free/png-256/upi-2085056-1747946.png" style="width: 20px; vertical-align: middle;"> UPI (GPay, PhonePe)</span>
                    </div>
                    <div class="po-details">
                        <input type="text" placeholder="Enter your UPI ID (e.g., example@upi)" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>

                <div class="payment-option" onclick="selectPaymentMethod(this)">
                    <div class="po-header">
                        <input type="radio" name="payMethod" value="cod">
                        <span><i class="fa fa-money"></i> Cash On Delivery</span>
                    </div>
                    <div class="po-details">
                        <p style="margin:0; font-size: 13px; color: #555;">Pay in cash when your order is delivered to you.</p>
                    </div>
                </div>
            </div>
            <div class="pm-footer">
                <button class="pm-pay-btn" id="finalPayBtn" onclick="processPayment()">Pay Securely</button>
            </div>
        </div>
    </div>

    <style>
        .payment-modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); display: none; justify-content: center; align-items: center; z-index: 10000;
        }
        .payment-modal {
            background: #fff; width: 100%; max-width: 500px; border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); overflow: hidden; animation: slideUp 0.3s ease;
        }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .pm-header {
            padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;
        }
        .pm-header h2 { margin: 0; font-size: 20px; color: #333; }
        .pm-close { background: none; border: none; font-size: 24px; cursor: pointer; color: #888; }
        .pm-body { padding: 20px; background: #fafafa; }
        .payment-option {
            background: #fff; border: 1px solid #eee; border-radius: 8px; margin-bottom: 15px; overflow: hidden; cursor: pointer; transition: 0.3s;
        }
        .payment-option:hover { border-color: #ff5c8a; }
        .payment-option.active { border-color: #ff5c8a; box-shadow: 0 4px 10px rgba(255, 92, 138, 0.1); }
        .po-header { padding: 15px; display: flex; align-items: center; gap: 10px; font-weight: bold; color: #444; }
        .po-details { padding: 0 15px 15px; display: none; }
        .payment-option.active .po-details { display: block; }
        .pm-footer { padding: 20px; border-top: 1px solid #eee; text-align: right; background: #fff; }
        .pm-pay-btn {
            background: #ff5c8a; color: #fff; border: none; padding: 12px 30px; font-size: 16px; border-radius: 6px; cursor: pointer; transition: 0.3s; font-weight: bold; width: 100%;
        }
        .pm-pay-btn:hover { background: #e04a79; }
        .pm-pay-btn:disabled { opacity: 0.7; cursor: not-allowed; }
    </style>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
</body>

</html>