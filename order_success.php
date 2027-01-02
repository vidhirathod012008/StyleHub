<?php
session_start();

$order_id = (int) ($_SESSION['last_order_id'] ?? 0);

if ($order_id < 1) {
    header('Location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f3ef">
    <title>Order confirmed | StyleHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="order-success-page">
    <section class="order-success-card" aria-labelledby="order-success-title">
        <div class="order-success-icon" aria-hidden="true">
            <svg viewBox="0 0 48 48" focusable="false">
                <path d="m13 24 7 7 15-16" />
            </svg>
        </div>
        <p class="order-success-kicker">ORDER CONFIRMED</p>
        <h1 id="order-success-title">Thanks for your order.</h1>
        <p class="order-success-copy">Your style is on its way. We’ve received your order and will get it ready for you.</p>

        <div class="order-success-number">
            <span>YOUR ORDER NUMBER</span>
            <strong>#<?php echo $order_id; ?></strong>
        </div>

        <div class="order-success-next">
            <span class="order-success-next-icon" aria-hidden="true">01</span>
            <div>
                <strong>What happens next?</strong>
                <p>We’ll prepare your items and update your order status as it moves forward.</p>
            </div>
        </div>

        <div class="order-success-actions">
            <a class="order-success-primary" href="products.php">Shop the collection <span aria-hidden="true">→</span></a>
            <a class="order-success-secondary" href="index.php">Back to home</a>
        </div>
        <p class="order-success-help">Need a hand? <a href="contact.php">Contact our team</a></p>
    </section>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
