<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About StyleHUB | Everyday Fashion</title>
    <meta name="description" content="Learn about StyleHUB and explore everyday fashion for him and her.">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main class="about-page">
    <section class="about-hero">
        <p class="section-kicker">OUR STORY</p>
        <h1>Style that feels like you.</h1>
        <p>StyleHUB is a place to explore everyday fashion for him and her. Find the pieces that fit your day, your plans and your personal style.</p>
        <a class="about-primary-link" href="products.php">Explore the collection <span aria-hidden="true">&#8594;</span></a>
    </section>

    <section class="about-video-section">
        <div class="about-video-copy">
            <p class="section-kicker">STYLE IN MOTION</p>
            <h2>A closer look at fashion and finding your style.</h2>
            <p>Take a short visual tour through a clothing collection for a little style inspiration.</p>
            <small>Stock footage via <a href="https://www.pexels.com/video/various-clothing-and-apparel-at-a-store-8306450/" target="_blank" rel="noopener noreferrer">Pexels</a>.</small>
        </div>
        <video class="about-video" controls preload="metadata" poster="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1200&q=80" aria-label="Clothing and apparel in a fashion store">
            <source src="https://videos.pexels.com/video-files/8306450/8306450-hd_1920_1080_25fps.mp4" type="video/mp4">
            Your browser does not support embedded video. <a href="https://www.pexels.com/video/various-clothing-and-apparel-at-a-store-8306450/">View the video on Pexels</a>.
        </video>
    </section>

    <section class="about-intro">
        <div>
            <p class="section-kicker">ABOUT STYLEHUB</p>
            <h2>Everyday choices. Your own way.</h2>
        </div>
        <p>Getting dressed is part of how you show up in the world. Our collections bring together clothing across familiar categories, so you can browse, discover something new and build a wardrobe that feels personal.</p>
    </section>

    <section class="about-values" aria-label="What you can find at StyleHUB">
        <article class="about-value-card">
            <span>01</span>
            <h3>For him and her</h3>
            <p>Explore men’s and women’s collections from one place.</p>
        </article>
        <article class="about-value-card">
            <span>02</span>
            <h3>Browse your way</h3>
            <p>Choose a collection or category and find styles for your day.</p>
        </article>
        <article class="about-value-card">
            <span>03</span>
            <h3>Made personal</h3>
            <p>Pick the pieces that fit your taste and make them your own.</p>
        </article>
    </section>

    <section class="about-details">
        <div class="about-details-heading">
            <p class="section-kicker">A LITTLE MORE TO EXPLORE</p>
            <h2>Find the style you’re looking for.</h2>
            <p>Browse by collection, then narrow things down to the clothing category that suits you.</p>
        </div>
        <div class="about-category-list">
            <a href="products.php?category=Men"><span>01</span><strong>Men</strong><small>Shirts, T-shirts, denim, kurtas and blazers</small><b aria-hidden="true">&#8594;</b></a>
            <a href="products.php?category=Women"><span>02</span><strong>Women</strong><small>Shirts, T-shirts, denim, kurtis and gowns</small><b aria-hidden="true">&#8594;</b></a>
            <a href="products.php"><span>03</span><strong>All styles</strong><small>See the full collection in one place</small><b aria-hidden="true">&#8594;</b></a>
        </div>
    </section>

    <section class="about-shopping">
        <p class="section-kicker">HOW SHOPPING WORKS</p>
        <h2>From browsing to your order</h2>
        <div class="about-shopping-steps">
            <article><span>01</span><h3>Explore</h3><p>Browse collections and open a product to check its details.</p></article>
            <article><span>02</span><h3>Add to cart</h3><p>Choose the items you want and review them in your cart.</p></article>
            <article><span>03</span><h3>Manage your order</h3><p>After checkout, visit My Orders to view your order information.</p></article>
        </div>
    </section>

    <section class="about-next">
        <div>
            <p class="section-kicker">YOUR STYLE STARTS HERE</p>
            <h2>Find your next favourite.</h2>
        </div>
        <div class="about-next-links">
            <a href="products.php">Shop the collection <span aria-hidden="true">&#8594;</span></a>
            <a href="reviews.php">Read customer reviews <span aria-hidden="true">&#8594;</span></a>
        </div>
    </section>
</main>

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
