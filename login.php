<?php
session_start();
require_once 'db.php'; // Includes database connection AND auto-bootstraps
$error = '';
$redirect = $_GET['redirect'] ?? 'index.php';

// Auto-navigate back to redirect if already logged in via Session (backend truth)
// We must echo JS here instead of header redirect to ensure localStorage is repaired if it was cleared
if (isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] === true && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $redirect);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($action === 'signup') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        $uppercase = preg_match('@[A-Z]@', $password);
        $specialChars = preg_match('@[^\w\s]@', $password);

        if (strlen($password) < 8 || !$uppercase || !$specialChars) {
            $error = 'Password must be at least 8 characters long, contain an uppercase letter and a special character.';
        } else {
            // Check if email already exists in DB
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $error = 'An account with this email already exists.';
            } else {
                // Save user to DB
                $userId = 'RH-' . rand(10000, 99999);
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                $insertStmt = $conn->prepare("INSERT INTO users (user_id, name, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)");
                $insertStmt->bind_param("sssss", $userId, $name, $email, $phone, $hashedPassword);

                if ($insertStmt->execute()) {
                    $_SESSION['isLoggedIn'] = true;
                    $_SESSION['userEmail'] = $email;
                    $_SESSION['userId'] = $userId;
                    $_SESSION['userName'] = $name;
                    $_SESSION['userPhone'] = $phone;

                    header('Location: ' . $redirect);
                    exit();
                } else {
                    $error = 'Failed to create account. Try again.';
                }
            }
        }
    } elseif ($action === 'login') {
        // Fetch user from DB
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // If the user doesn't exist, we will NOT fallback to auto-creation anymore because it's a real DB.
        // Wait, if they had the mock account, they need to sign up again. We will show generic 'Invalid email or password'.
        if ($result->num_rows > 0) {
            $userRow = $result->fetch_assoc();

            // Allow plain text fallback for previously mocked sessions that might somehow be manually injected, 
            // but standard is password_verify
            $isValidPassword = password_verify($password, $userRow['password_hash']) || $password === $userRow['password_hash'];

            if ($isValidPassword) {
                $_SESSION['isLoggedIn'] = true;
                $_SESSION['userEmail'] = $email;
                $_SESSION['userId'] = $userRow['user_id'];
                $_SESSION['userName'] = $userRow['name'];
                $_SESSION['userPhone'] = $userRow['phone'];

                $name = $userRow['name'];
                $userId = $userRow['user_id'];
                $phone = $userRow['phone'];

                header('Location: ' . $redirect);
                exit();
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login - Rosery Hub</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="common.js"></script>
    <style>
        .login-wrapper {
            display: flex;
            max-width: 900px;
            margin: 60px auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            min-height: 550px;
        }

        .login-image-side {
            flex: 1;
            background: url('images/pink.jpg') center/cover no-repeat;
            position: relative;
        }

        .login-form-side {
            flex: 1;
            padding: 50px 40px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form-side h2 {
            font-family: 'Times New Roman', serif;
            font-size: 32px;
            color: #333;
            margin-bottom: 25px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        .form-group:last-of-type {
            margin-bottom: 18px;
        }

        #nameGroup {
            margin-bottom: 15px !important;
        }

        .form-group label {
            display: none;
            /* Hide labels for a cleaner look like the screenshot */
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
            background-color: #fafafa;
        }

        .form-group input:focus {
            border-color: #ff5c8a;
            background-color: #fff;
        }

        .login-submit-btn {
            width: 100%;
            background: #ff5c8a;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        .login-submit-btn:hover {
            background: #c22978;
        }

        .switch-form {
            margin-top: 25px;
            font-size: 14px;
            color: #666;
            text-align: left;
        }

        .switch-form a {
            color: #6495ED;
            text-decoration: none;
            font-weight: normal;
        }

        .switch-form a:hover {
            text-decoration: underline;
        }

        .terms-text {
            font-size: 12px;
            color: #999;
            text-align: center;
            margin-top: 20px;
            display: none;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                margin: 40px 20px;
                min-height: auto;
            }

            .login-image-side {
                min-height: 250px;
            }

            .login-form-side {
                padding: 40px 20px;
            }
        }
    </style>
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

                <a href="login.php" id="authLink" class="nav-action-link "><ion-icon
                        name="person-circle-outline"></ion-icon></a>
                <a href="#" onclick="toggleWishlistModal(event)" class="nav-action-link"><ion-icon
                        name="heart-outline"></ion-icon></a>
                <a href="cart.php" class="cart-icon nav-action-link"><ion-icon name="cart-outline"></ion-icon><span
                        class="cart-badge hidden" id="cartCount">0</span></a>
            </div>
        </nav>
    </header>

    <div class="login-wrapper" id="authWrapper">
        <div class="login-image-side">
        </div>
        <div class="login-form-side">
            <h2 id="formTitle">Welcome Back</h2>

            <?php if (!empty($error)): ?>
                <div style="color: #ff5c8a; font-size: 14px; margin-bottom: 20px; font-weight: 500;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form id="authForm" method="POST" autocomplete="off"
                action="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>">
                <input type="hidden" name="action" id="formAction" value="login">

                <div class="form-group" id="nameGroup" style="display: none;">
                    <label>Full Name</label>
                    <input type="text" name="name" id="nameInput" placeholder="Full Name" autocomplete="off">
                </div>
                <div class="form-group" id="phoneGroup" style="display: none;">
                    <label>Phone</label>
                    <input type="tel" name="phone" id="phoneInput" placeholder="Phone Number" autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Email" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password" required autocomplete="new-password">
                </div>
                <button type="submit" class="login-submit-btn" id="submitBtn">Continue</button>
            </form>
            <p class="switch-form" id="switchText">Don't have an account? <a href="#" onclick="toggleMode(event)">Sign
                    Up</a></p>
        </div>
    </div>

    <script>
        let isLoginMode = true; // Started as Welcome Back

        function toggleMode(event) {
            if (event) event.preventDefault();
            isLoginMode = !isLoginMode;

            const formTitle = document.getElementById('formTitle');
            const nameGroup = document.getElementById('nameGroup');
            const nameInput = document.getElementById('nameInput');
            const phoneGroup = document.getElementById('phoneGroup');
            const phoneInput = document.getElementById('phoneInput');
            const formAction = document.getElementById('formAction');
            const switchText = document.getElementById('switchText');

            if (isLoginMode) {
                formTitle.innerText = 'Welcome Back';
                nameGroup.style.display = 'none';
                nameInput.removeAttribute('required');
                phoneGroup.style.display = 'none';
                phoneInput.removeAttribute('required');
                formAction.value = 'login';
                switchText.innerHTML = "Don't have an account? <a href='#' onclick='toggleMode(event)'>Sign Up</a>";
            } else {
                formTitle.innerText = 'Create Account';
                nameGroup.style.display = 'block';
                nameInput.setAttribute('required', 'required');
                phoneGroup.style.display = 'block';
                phoneInput.setAttribute('required', 'required');
                formAction.value = 'signup';
                switchText.innerHTML = "Already have an account? <a href='#' onclick='toggleMode(event)'>Login</a>";
            }
        }
    </script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
</body>

</html>