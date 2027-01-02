<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $cartKey = (string)($_POST['cart_key'] ?? '');
    if ($cartKey !== '' && isset($_SESSION['cart'][$cartKey])) unset($_SESSION['cart'][$cartKey]);
    header('Location: cart.php');
    exit;
}

$cart = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
function cart_image_src($image) {
    $image = trim((string)$image);
    if ($image === '') return 'images/cde1b9c8f6bbc36458a9f6af.jpg';
    if (preg_match('/^https?:\/\//i', $image)) return $image;
    return 'images/' . rawurlencode(basename($image));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart | StyleHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="cart-section">
    <div class="cart-heading">
        <div><p class="eyebrow">YOUR SELECTION</p><h1>Shopping Cart</h1><p class="cart-subtitle">Review your products before placing your order.</p></div>
        <a class="continue-btn cart-continue" href="products.php?choose_category=1">Continue Shopping</a>
    </div>
    <?php if (empty($cart)) { ?>
        <div class="empty-cart"><div class="empty-cart-icon">🛒</div><h2>Your cart is empty</h2><p>Find something you love and add it to your cart.</p><a class="checkout-btn" href="products.php">Explore Products</a></div>
    <?php } else { ?>
        <div class="cart-container">
            <section class="cart-items" aria-label="Cart products">
                <?php foreach ($cart as $cartKey => $item) {
                    if (!is_array($item) || !isset($item['price'], $item['quantity'])) continue;
                    $price = (float)$item['price']; $quantity = max(1, (int)$item['quantity']); $subtotal = $price * $quantity; $total += $subtotal;
                ?>
                <article class="cart-card">
                    <img class="cart-product-image" src="<?php echo htmlspecialchars(cart_image_src($item['image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string)($item['name'] ?? 'Product'), ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="cart-info">
                        <div class="cart-product-topline"><div><p class="cart-label">STYLEHUB PRODUCT</p><h2><?php echo htmlspecialchars((string)($item['name'] ?? 'Product'), ENT_QUOTES, 'UTF-8'); ?></h2></div><strong class="cart-item-total">₹<?php echo number_format($subtotal, 2); ?></strong></div>
                        <div class="cart-meta"><span>Size: <b><?php echo htmlspecialchars((string)($item['size'] ?? '—'), ENT_QUOTES, 'UTF-8'); ?></b></span><span>Quantity: <b><?php echo $quantity; ?></b></span><span>Price: <b>₹<?php echo number_format($price, 2); ?></b></span></div>
                        <div class="cart-actions">
                            <?php if (!empty($item['id'])): ?><a class="review-link" href="product_reviwe.php?id=<?php echo (int)$item['id']; ?>">Write a review</a><?php endif; ?>
                            <form method="post" class="remove-form"><input type="hidden" name="cart_key" value="<?php echo htmlspecialchars((string)$cartKey, ENT_QUOTES, 'UTF-8'); ?>"><button type="submit" name="remove_item" class="remove-btn">Remove</button></form>
                        </div>
                    </div>
                </article>
                <?php } ?>
            </section>
            <aside class="cart-summary"><p class="eyebrow">ORDER SUMMARY</p><h2>Cart total</h2><div class="summary-row"><span>Items</span><span><?php echo count($cart); ?></span></div><div class="summary-row"><span>Delivery</span><span class="free-text">FREE</span></div><div class="summary-total"><span>Total</span><strong>₹<?php echo number_format($total, 2); ?></strong></div><p class="cod-note">✓ Cash on Delivery available</p><a class="checkout-btn checkout-full" href="checkout.php">Proceed to Checkout</a></aside>
        </div>
    <?php } ?>
</main>
</body>
</html>
<?php ob_end_flush(); ?>
