<?php
session_start();
require_once 'config/db.php';

// 1. Customer Login Check
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Check Cart
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$error = "";

// 3. Calculate Total
$total = 0;

foreach ($cart as $item) {
    $total += (float)$item['price'] * (int)$item['quantity'];
}

// 4. Place Order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $email === '' ||
        $phone === '' || $address === '') {

        $error = "Please fill all details.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Enter a valid email address.";

    } else {

        $customer_id = (int)$_SESSION['customer_id'];

        try {

            // Start Transaction
            mysqli_begin_transaction($conn);

            // 5. Insert Order
            $sql = "INSERT INTO orders
            (customer_id, customer_name, email, phone, address, total_amount)
            VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "issssd",
                $customer_id,
                $name,
                $email,
                $phone,
                $address,
                $total
            );

            mysqli_stmt_execute($stmt);

            $order_id = mysqli_insert_id($conn);

            mysqli_stmt_close($stmt);

            // 6. Insert Order Items
            $item_sql = "INSERT INTO order_items
            (order_id, product_id, product_name, price, size, quantity)
            VALUES (?, ?, ?, ?, ?, ?)";

            $item_stmt = mysqli_prepare($conn, $item_sql);

            foreach ($cart as $item) {

                $product_id = (int)$item['id'];
                $product_name = $item['name'];
                $price = (float)$item['price'];
                $size = $item['size'];
                $quantity = (int)$item['quantity'];

                mysqli_stmt_bind_param(
                    $item_stmt,
                    "iisdsi",
                    $order_id,
                    $product_id,
                    $product_name,
                    $price,
                    $size,
                    $quantity
                );

                mysqli_stmt_execute($item_stmt);
            }

            mysqli_stmt_close($item_stmt);

            // 7. Commit Transaction
            mysqli_commit($conn);

            // 8. Clear Cart
            $_SESSION['cart'] = [];

            $_SESSION['last_order_id'] = $order_id;

            // 9. Redirect
            header("Location: order_success.php");
            exit;

        } catch (Throwable $e) {

            mysqli_rollback($conn);

            $error = "Order failed. Please try again.";

            error_log($e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | StyleHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'header.php'; ?>

<section class="details-section checkout-section">

    <div class="details-content checkout-card">

        <h1>Checkout</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
        </p>

        <?php if ($error !== '') { ?>

            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php } ?>

        <h2>Customer Details</h2>

        <form method="POST" class="checkout-form">
            <div class="checkout-fields">
                <div class="form-field">
                    <label for="customer-name">Full Name</label>
                    <input id="customer-name" type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['customer_name']); ?>" placeholder="Enter your full name" autocomplete="name" required>
                </div>
                <div class="form-field">
                    <label for="customer-email">Email Address</label>
                    <input id="customer-email" type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['customer_email']); ?>" placeholder="you@example.com" autocomplete="email" required>
                </div>
                <div class="form-field">
                    <label for="customer-phone">Phone Number</label>
                    <input id="customer-phone" type="tel" name="phone" placeholder="Enter your phone number" autocomplete="tel" required>
                </div>
                <div class="form-field form-field-full">
                    <label for="delivery-address">Delivery Address</label>
                    <textarea id="delivery-address" name="address" rows="4" placeholder="House no., street, city, state and PIN code" autocomplete="street-address" required></textarea>
                </div>
            </div>

            <h2>Payment Method</h2>
            <div class="payment-option">
                <span class="payment-icon">💵</span>
                <span><strong>Cash on Delivery</strong><small>Pay when your order is delivered to you.</small></span>
                <input type="radio" name="payment_method" value="cod" checked aria-label="Cash on Delivery">
            </div>

            <h2 class="checkout-subheading">Order Summary</h2>

            <div class="checkout-summary-list">
            <?php foreach ($cart as $item) { ?>

                <p class="checkout-summary-item">
                    <?php echo htmlspecialchars($item['name']); ?>

                    | Size:
                    <?php echo htmlspecialchars($item['size']); ?>

                    | Quantity:
                    <?php echo (int)$item['quantity']; ?>

                    | Price: ₹
                    <?php echo number_format(
                        $item['price'] * $item['quantity'],
                        2
                    ); ?>
                </p>

            <?php } ?>
            </div>

            <h2>
                Grand Total: ₹<?php echo number_format($total, 2); ?>
            </h2>

            <button type="submit" name="place_order" class="add-btn place-order-btn">
                Place Order
            </button>

        </form>

    </div>

</section>

</body>
</html>
