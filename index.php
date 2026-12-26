<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StyleHub | Fashion Store</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navbar -->
<?php include 'header.php'; ?>


<!-- Hero Section -->
<section class="hero">

    <div class="hero-content">

        <p class="hero-kicker"><span></span> STYLEHUB — THE NEW SEASON</p>

        <h1>Wear what<br>moves you.</h1>

        <p>
            Thoughtful everyday pieces, made for wherever your day takes you.
        </p>

        <a href="products.php?choose_category=1" class="shop-btn">
            Shop Now <span aria-hidden="true">→</span>
        </a>

    </div>

</section>

<!-- About StyleHUB -->
<section class="brand-story" id="about">
    <div class="brand-story-copy">
        <p class="section-kicker">A LITTLE ABOUT US</p>
        <h2>Good style should feel like you.</h2>
        <p>StyleHUB brings together easy-to-wear fashion for the everyday. Explore pieces for work, weekends and everything in between, then make each look your own.</p>
        <a class="story-link" href="products.php?choose_category=1">Explore the collection <span aria-hidden="true">&#8594;</span></a>
    </div>
    <div class="brand-story-note">
        <span class="story-mark" aria-hidden="true">S.</span>
        <p>Find your favourites.<br>Wear them your way.</p>
        <span class="story-note-caption">STYLEHUB / EVERYDAY STYLE</span>
    </div>
</section>


<!-- Categories -->
<section class="category" id="collections">
    <p class="section-kicker">EXPLORE THE COLLECTION</p>
    <h2>Shop by style</h2>
    <p class="section-intro">Browse everyday favourites for him and her.</p>

    <div class="category-container">
        <div class="category-card"><div class="category-copy"><p>MEN / SHIRTS</p><h3>Easy shirts</h3><a href="products.php?category=Men%20-%20Shirt">Shop shirts <span aria-hidden="true">&#8594;</span></a></div></div>
        <div class="category-card"><div class="category-copy"><p>MEN / T-SHIRTS</p><h3>Everyday tees</h3><a href="products.php?category=Men%20-%20T-Shirt">Shop T-shirts <span aria-hidden="true">&#8594;</span></a></div></div>
        <div class="category-card"><div class="category-copy"><p>MEN / DENIM</p><h3>Denim days</h3><a href="products.php?category=Men%20-%20Jeans-Cargo">Shop jeans <span aria-hidden="true">&#8594;</span></a></div></div>
        <div class="category-card"><div class="category-copy"><p>WOMEN / SHIRTS</p><h3>Relaxed layers</h3><a href="products.php?category=Women%20-%20Shirt">Shop shirts <span aria-hidden="true">&#8594;</span></a></div></div>
        <div class="category-card"><div class="category-copy"><p>WOMEN / T-SHIRTS</p><h3>Everyday ease</h3></div></div>
        <div class="category-card"><div class="category-copy"><p>WOMEN / GOWNS</p><h3>Occasion ready</h3><a href="products.php?category=Women%20-%20Gown">Shop gowns <span aria-hidden="true">&#8594;</span></a></div></div>
    </div>
</section>


<section class="explore-section">
    <p class="section-kicker">MORE FROM STYLEHUB</p>
    <h2>Explore StyleHUB</h2>
    <p class="section-intro">Find your next look, read customer reviews or manage your account.</p>
    <div class="explore-links">
        <a href="products.php"><span>01</span><strong>Shop all styles</strong><b aria-hidden="true">&#8594;</b></a>
        <a href="reviews.php"><span>02</span><strong>Customer reviews</strong><b aria-hidden="true">&#8594;</b></a>
        <a href="cart.php"><span>03</span><strong>Your cart</strong><b aria-hidden="true">&#8594;</b></a>
        <a href="my_orders.php"><span>04</span><strong>My orders</strong><b aria-hidden="true">&#8594;</b></a>
        <a href="my_profile.php"><span>05</span><strong>My profile</strong><b aria-hidden="true">&#8594;</b></a>
        <a href="#about"><span>06</span><strong>About StyleHUB</strong><b aria-hidden="true">&#8594;</b></a>
    </div>
    <div class="explore-gallery">
        <h3>Everyday style inspiration</h3>
        <div class="explore-gallery-grid">
            <a href="products.php?category=Men" aria-label="Shop men's clothing" style="--gallery-image:url('https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&amp;fit=crop&amp;w=900&amp;q=85')"><span>MEN'S STYLE</span></a>
            <a href="products.php?category=Women" aria-label="Shop women's clothing" style="--gallery-image:url('https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&amp;fit=crop&amp;w=900&amp;q=85')"><span>WOMEN'S STYLE</span></a>
            <a href="products.php?category=Women" aria-label="Explore everyday fashion for men and women" style="--gallery-image:url('https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&amp;fit=crop&amp;w=900&amp;q=85')"><span>EVERYDAY LOOKS</span></a>
        </div>
    </div>
</section>

<section class="shopping-points" aria-label="The StyleHUB experience">
    <div class="shopping-point">
        <span>01</span>
        <h3>Made for everyday</h3>
        <p>Discover wearable styles for the moments that make up your day.</p>
    </div>
    <div class="shopping-point">
        <span>02</span>
        <h3>Something for everyone</h3>
        <p>Browse our men’s and women’s collections in one place.</p>
    </div>
    <div class="shopping-point">
        <span>03</span>
        <h3>Find your next favourite</h3>
        <p>Explore the collection and choose pieces that feel like you.</p>
    </div>
</section>


<footer id="contact" class="site-footer">
    <div class="footer-main">
        <div class="footer-about">
            <a class="footer-brand" href="index.php">StyleHUB<span>.</span></a>
            <p>Everyday fashion, picked for the way you live. Explore styles for him and her, and make each look your own.</p>
            <a class="footer-about-link" href="about.php">About StyleHUB <span aria-hidden="true">&#8594;</span></a>
        </div>
        <div class="footer-column">
            <h3>Shop</h3>
            <a href="products.php">All styles</a>
            <a href="products.php?category=Men">Men</a>
            <a href="products.php?category=Women">Women</a>
        </div>
        <div class="footer-column">
            <h3>Customer care</h3>
            <a href="reviews.php">Customer reviews</a>
            <a href="my_orders.php">My orders</a>
            <a href="cart.php">Shopping cart</a>
        </div>
        <div class="footer-column">
            <h3>Your account</h3>
            <a href="my_profile.php">My profile</a>
            <a href="login.php">Sign in</a>
            <a href="register.php">Create account</a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>Wear your style. Express yourself.</p>
        <p>&copy; 2026 StyleHUB. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
