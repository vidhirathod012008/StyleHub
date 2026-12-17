<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StyleHub | Fashion Store</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Navbar -->
<header class="header">

    <div class="logo"><a href="index.php">StyleHUB</a></div>

    <div class="header-navigation">
    <nav class="navbar" id="navbar">
        <a href="index.php">Home</a>
        <a href="index.php#about">About</a>
        <div class="nav-dropdown">
            <button class="nav-dropdown-toggle" type="button">Products</button>
            <div class="nav-dropdown-menu">
                <div class="nav-submenu">
                    <a href="products.php?category=Men">Men</a>
                    <div class="nav-submenu-menu">
                        <a href="index.php">Shirt</a>
                        <a href="index.php">T-Shirt</a>
                        <a href="index.php">Jeans-Cargo</a>
                        <a href="index.php">Kurta-Payjama</a>
                        <a href="index.php">Blazer</a>
                    </div>
                </div>
                <div class="nav-submenu">
                    <a href="products.php?category=Women">Women</a>
                    <div class="nav-submenu-menu">
                        <a href="index.php">Shirt</a>
                        <a href="index.php">T-Shirt</a>
                        <a href="index.php">Jeans-Cargo</a>
                        <a href="index.php">Kurti</a>
                        <a href="index.php">Gown</a>
                    </div>
                </div>
            </div>
        </div>
        <a href="index.php">Reviews</a>
        <a href="index.php">Contact</a>
    </nav>
    <nav class="account-navbar" aria-label="Account navigation">
        <a href="index.php">My Orders</a>
        <a href="index.php">Cart</a>
        <a href="index.php">My Profile</a>
        <a href="index.php">Logout</a>
    </nav>
    </div>

    <button class="menu-btn" id="menuBtn"
            aria-label="Toggle navigation"
            aria-expanded="false">
        ☰
    </button>

</header>


<!-- Hero Section -->
<section class="hero">

    <div class="hero-content">

        <h4>NEW COLLECTION 2026</h4>

        <h1>Discover Your<br>Perfect Style</h1>

        <p>
            Explore the latest fashion trends.
            Make your style unique.
        </p>

        <a href="index.php" class="shop-btn">
            SHOP NOW
        </a>

    </div>

</section>


<!-- Categories -->
<section class="category" id="about">

    <h2>Shop By Category</h2>

    <div class="category-container">

        <div class="category-card">
            <h3>Men's Wear</h3>
            <p>Explore Collection</p>
            <a href="index.php">Shop Now</a>
        </div>

        <div class="category-card">
            <h3>Women's Wear</h3>
            <p>Explore Collection</p>
            <a href="index.php">Shop Now</a>
        </div>

    </div>

</section>


<!-- Featured Products -->
<section class="featured">

    <h2>Featured Products</h2>

    <p>Discover our latest collection</p>

    <div class="product-container">

        <div class="product-card">

            <img
                src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500"
                alt="T-shirt">

            <h3>Classic T-Shirt</h3>

            <p>₹599</p>

            <a href="index.php">
                <button type="button">View Details</button>
            </a>

        </div>


        <div class="product-card">

            <img
                src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=500"
                alt="Jeans">

            <h3>Blue Jeans</h3>

            <p>₹999</p>

            <a href="index.php">
                <button type="button">View Details</button>
            </a>

        </div>


        <div class="product-card">

            <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQp1G7UBurTqAM-yKQhf3HJzi30rowFNsBMtv-C2zcfNw&s=10"
                alt="Jacket">

            <h3>PAINTED TIE SHIRT</h3>

            <p>₹399</p>

            <a href="index.php">
                <button type="button">View Details</button>
            </a>

        </div>

    </div>

</section>


<!-- Footer -->
<footer id="contact">

    <h2>StyleHub.</h2>
    <p>Wear Your Style. Express Yourself.</p>
    <p>vidhi Rathos</p>

    <p>© 2026 StyleHub. All Rights Reserved.</p>

</footer>

</body>
</html>
