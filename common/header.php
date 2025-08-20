<?php

// session_start(); // Uncomment if session is not started elsewhere
$isLoggedIn = false;
if (isset($_SESSION["isLoggedIn"]) && $_SESSION["isLoggedIn"] == true) {
    $isLoggedIn = true;
}
?>

<header>
    <div class="top-bar">
        <div class="logo">
            <i class="fas fa-shopping-bag"></i>
            <span>Easy<span class="highlight">Buy</span></span>
        </div>

        <ul class="nav-links">
            <li><a href="/EB/index.php">Home</a></li>
            <li><a href="pages/about.php">About</a></li>
            <li><a href="pages/contact.php">Contact</a></li>
        </ul>

        <div class="search-container">
            <input type="text" id="search-input" placeholder="Search for products, brands, and categories...">
        </div>

        <div class="user-actions">
            <button class="action-btn">
                <i class="fas fa-heart"></i>
                <span class="badge">3</span>
            </button>
            <button class="action-btn" id="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span class="badge">2</span>
            </button>
        </div>
        <div class="d-flex">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if ($isLoggedIn) { ?>
                            <li><a class="dropdown-item" href="/EB/pages/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        <?php } else { ?>
                            <li><a class="dropdown-item" href="/EB/pages/login.php"><i class="fas fa-sign-in-alt me-2"></i> Login</a></li>
                            <!-- <li><a class="dropdown-item" href="/EB/pages/signup.php"><i class="fas fa-user-plus me-2"></i> Sign Up</a></li> -->
                        <?php } ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</header>