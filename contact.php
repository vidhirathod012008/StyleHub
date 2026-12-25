<?php
session_start();
require_once __DIR__ . '/config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact StyleHUB | We’re Here to Help</title>
    <meta name="description" content="Get help with your StyleHUB account, orders, or shopping experience.">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main class="contact-page">
    <section class="contact-hero">
        <p class="section-kicker">CONTACT STYLEHUB</p>
        <h1>How can we help?</h1>
        <p>Tell us a little about yourself and what you need help with. We will be glad to hear from you.</p>
    </section>
    <section class="contact-form-section">
        <div class="contact-form-intro">
            <p class="section-kicker">SEND US A MESSAGE</p>
            <h2>Let’s talk.</h2>
            <p>Fill in your details and write us a message. Fields marked with * are required.</p>
            <div class="contact-form-aside"><span aria-hidden="true">&#9993;</span><div><strong>Your details</strong><p>Use an email address where we can reach you about your enquiry.</p></div></div>
        </div>
        <form class="contact-form" method="post" action="contact.php">
            <div class="contact-form-fields">
                <div class="contact-field">
                    <label for="contact-name">Full name <span>*</span></label>
                    <input id="contact-name" name="name" type="text" autocomplete="name" placeholder="Your full name" required>
                </div>
                <div class="contact-field">
                    <label for="contact-email">Email address <span>*</span></label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
                </div>
                <div class="contact-field">
                    <label for="contact-phone">Phone number</label>
                    <input id="contact-phone" name="phone" type="tel" autocomplete="tel" placeholder="Your phone number">
                </div>
                <div class="contact-field">
                    <label for="contact-topic">What is this about? <span>*</span></label>
                    <select id="contact-topic" name="topic" required>
                        <option value="" disabled selected>Select a topic</option>
                        <option value="order">Order help</option>
                        <option value="product">Product question</option>
                        <option value="account">Account help</option>
                        <option value="other">Something else</option>
                    </select>
                </div>
                <div class="contact-field contact-field-wide">
                    <label for="contact-message">Your message <span>*</span></label>
                    <textarea id="contact-message" name="message" rows="5" placeholder="How can we help?" required></textarea>
                </div>
            </div>
            <button class="contact-submit" type="submit">Send message <span aria-hidden="true">&#8594;</span></button>
        </form>
    </section>
    <section class="contact-options" aria-label="Ways to get help">
        <article class="contact-option">
            <span>01 / ORDERS</span>
            <h2>Need an order update?</h2>
            <p>View your order details or check its current status from your account.</p>
            <a href="my_orders.php">Go to My Orders <b aria-hidden="true">&#8594;</b></a>
        </article>
        <article class="contact-option">
            <span>02 / YOUR ACCOUNT</span>
            <h2>Account help</h2>
            <p>Review your profile details or sign in to access your StyleHUB account.</p>
            <a href="my_profile.php">Open My Profile <b aria-hidden="true">&#8594;</b></a>
        </article>
        <article class="contact-option">
            <span>03 / FEEDBACK</span>
            <h2>Share your experience</h2>
            <p>Read customer reviews or leave feedback about a product you purchased.</p>
            <a href="reviews.php">Visit Reviews <b aria-hidden="true">&#8594;</b></a>
        </article>
    </section>
    <section class="contact-shopping">
        <div>
            <p class="section-kicker">STILL LOOKING?</p>
            <h2>We can help you find your next favourite.</h2>
        </div>
        <a class="about-primary-link" href="products.php">Browse the collection <span aria-hidden="true">&#8594;</span></a>
    </section>
</main>

<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-about"><a class="footer-brand" href="index.php">StyleHUB<span>.</span></a><p>Everyday fashion, picked for the way you live. Explore styles for him and her, and make each look your own.</p><a class="footer-about-link" href="about.php">About StyleHUB <span aria-hidden="true">&#8594;</span></a></div>
        <div class="footer-column"><h3>Shop</h3><a href="products.php">All styles</a><a href="products.php?category=Men">Men</a><a href="products.php?category=Women">Women</a></div>
        <div class="footer-column"><h3>Customer care</h3><a href="reviews.php">Customer reviews</a><a href="my_orders.php">My orders</a><a href="cart.php">Shopping cart</a></div>
        <div class="footer-column"><h3>Your account</h3><a href="my_profile.php">My profile</a><a href="login.php">Sign in</a><a href="register.php">Create account</a></div>
    </div>
    <div class="footer-bottom"><p>Wear your style. Express yourself.</p><p>&copy; 2026 StyleHUB. All rights reserved.</p></div>
</footer>
</body>
</html>
