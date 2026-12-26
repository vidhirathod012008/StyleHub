<div class="site-promo">
    <span>NEW SEASON, NEW YOU</span>
    <a href="products.php?choose_category=1">Explore the collection <span aria-hidden="true">&#8594;</span></a>
</div>

<header class="header">

    <div class="logo">
        <a href="index.php">StyleHUB</a>
    </div>

    <div class="header-navigation">
    <nav class="navbar" id="navbar">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <div class="nav-dropdown">
            <button class="nav-dropdown-toggle" type="button">Products</button>
            <div class="nav-dropdown-menu">
                <div class="nav-submenu">
                    <a href="products.php?category=Men">Men</a>
                    <div class="nav-submenu-menu">
                        <a href="products.php?category=Men%20-%20Shirt">Shirt</a>
                        <a href="products.php?category=Men%20-%20T-Shirt">T-Shirt</a>
                        <a href="products.php?category=Men%20-%20Jeans-Cargo">Jeans-Cargo</a>
                        <a href="products.php?category=Men%20-%20Kurta-Payjama">Kurta-Payjama</a>
                        <a href="products.php?category=Men%20-%20Blazer">Blazer</a>
                    </div>
                </div>
                <div class="nav-submenu">
                    <a href="products.php?category=Women">Women</a>
                    <div class="nav-submenu-menu">
                        <a href="products.php?category=Women%20-%20Shirt">Shirt</a>
                        <a href="products.php?category=Women%20-%20T-Shirt">T-Shirt</a>
                        <a href="products.php?category=Women%20-%20Jeans-Cargo">Jeans-Cargo</a>
                        <a href="products.php?category=Women%20-%20Kurti">Kurti</a>
                        <a href="products.php?category=Women%20-%20Gown">Gown</a>
                    </div>
                </div>
            </div>
        </div>
        <a href="reviews.php">Reviews</a>
        <a href="contact.php">Contact</a>
    </nav>
    <nav class="account-navbar" aria-label="Account navigation">
        <?php if (isset($_SESSION['customer_id'])) { ?>
        <a href="my_orders.php">My Orders</a>
        <a href="cart.php">Cart</a>
        <a href="my_profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
        <?php } else { ?>
        <a href="login.php">Login</a>
        <a href="register.php">Sign up</a>
        <?php } ?>
    </nav>
    </div>

    <button class="menu-btn" id="menuBtn"
            aria-label="Toggle navigation"
            aria-expanded="false">
        ☰
    </button>

</header>

<script src="js/script.js"></script>
