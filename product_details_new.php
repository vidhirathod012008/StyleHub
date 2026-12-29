<?php
ob_start();
session_start();

require_once 'config/db.php';

// Get Product ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid Product ID");
}

// Fetch Product
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$product) {
    die("Product not found");
}

$message = "";

// Fetch Average Rating and Total Reviews
$rating_sql = "SELECT
    AVG(rating) AS average_rating,
    COUNT(*) AS total_reviews
    FROM reviews
    WHERE product_id = ?";

$rating_stmt = mysqli_prepare($conn, $rating_sql);
mysqli_stmt_bind_param($rating_stmt, "i", $id);
mysqli_stmt_execute($rating_stmt);

$rating_result = mysqli_stmt_get_result($rating_stmt);
$rating_data = mysqli_fetch_assoc($rating_result);

$average_rating = (float)($rating_data['average_rating'] ?? 0);
$total_reviews = (int)($rating_data['total_reviews'] ?? 0);

mysqli_stmt_close($rating_stmt);

// Add to Cart
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_to_cart'])) {

    $size = trim($_POST['size'] ?? '');
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    $allowed_sizes = ['S', 'M', 'L', 'XL', 'XXL'];

    if (!in_array($size, $allowed_sizes, true)) {
        $message = "Please select a valid size.";
    } elseif (!$quantity || $quantity < 1) {
        $message = "Please enter a valid quantity.";
    } elseif ((int)$product['stock'] < 1) {
        $message = "Product is out of stock.";
    } elseif ($quantity > (int)$product['stock']) {
        $message = "Only " . (int)$product['stock'] . " items are available.";
    } else {

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $cart_key = $id . "_" . $size;

        if (isset($_SESSION['cart'][$cart_key])) {

            $new_quantity = (int)$_SESSION['cart'][$cart_key]['quantity'] + $quantity;

            if ($new_quantity > (int)$product['stock']) {
                $message = "Requested quantity exceeds available stock.";
            } else {
                $_SESSION['cart'][$cart_key]['quantity'] = $new_quantity;
                header("Location: cart.php");
                exit;
            }

        } else {

            $_SESSION['cart'][$cart_key] = [
                'id' => (int)$product['id'],
                'name' => $product['name'],
                'price' => (float)$product['price'],
                'image' => $product['image'],
                'size' => $size,
                'quantity' => $quantity
            ];

            header("Location: cart.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <title>
        <?php echo htmlspecialchars($product['name']); ?> - StyleHub
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .header .nav-dropdown-toggle,
        .header .menu-btn {
            width: auto;
            margin: 0;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .product-box {
            display: flex;
            gap: 40px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            flex-wrap: wrap;
        }

        .product-image,
        .product-info {
            flex: 1;
            min-width: 260px;
        }

        .product-image img {
            width: 100%;
            max-height: 450px;
            object-fit: contain;
            border-radius: 8px;
        }

        .product-info h1 {
            font-size: 30px;
            margin-top: 0;
        }

        .price {
            color: #e63946;
            font-size: 25px;
            font-weight: bold;
        }

        .description {
            line-height: 1.7;
            color: #555;
        }

        .product-rating {
            margin: 15px 0;
            padding: 12px;
            background: #fff8e7;
            border-radius: 5px;
            display: inline-block;
        }

        .stars {
            color: #f5a623;
            font-size: 22px;
            letter-spacing: 2px;
        }

        .rating-number {
            font-weight: bold;
            margin-left: 8px;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        select,
        input[type="number"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: #111;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #444;
        }

        button:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .review-section {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 10px;
        }

        .review-btn {
            display: inline-block;
            background: #111;
            color: white;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 5px;
        }

        .review-btn:hover {
            background: #444;
        }

        .message {
            color: red;
            margin-top: 15px;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #111;
        }

        @media(max-width: 650px) {
            .product-box {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="container">

    <div class="product-box">

        <!-- Product Image -->
        <div class="product-image">

            <?php if (!empty($product['image'])): ?>

                <img
                    src="<?php echo htmlspecialchars(product_image_src($product['image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                    referrerpolicy="no-referrer"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                >

            <?php else: ?>

                <p>Image not available</p>

            <?php endif; ?>

        </div>

        <!-- Product Information -->
        <div class="product-info">

            <h1>
                <?php echo htmlspecialchars($product['name']); ?>
            </h1>

            <p class="price">
                ₹<?php echo number_format((float)$product['price'], 2); ?>
            </p>

            <!-- Dynamic Product Rating -->
            <div class="product-rating">

                <?php
                $full_stars = (int)round($average_rating);
                $full_stars = max(0, min(5, $full_stars));
                $empty_stars = 5 - $full_stars;
                ?>

                <span class="stars">
                    <?php echo str_repeat("★", $full_stars); ?>
                    <?php echo str_repeat("☆", $empty_stars); ?>
                </span>

                <span class="rating-number">
                    <?php echo number_format($average_rating, 1); ?>/5
                </span>

                <br>

                <small>
                    <?php echo $total_reviews; ?> Customer Reviews
                </small>

            </div>

            <p class="description">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </p>

            <p>
                <strong>Available Stock:</strong>
                <?php echo (int)$product['stock']; ?>
            </p>

            <?php if ($message): ?>
                <p class="message">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <!-- Add to Cart -->
            <form method="POST">

                <label>Select Size</label>

                <select name="size" required>
                    <option value="">Choose Size</option>
                    <option value="S">Small (S)</option>
                    <option value="M">Medium (M)</option>
                    <option value="L">Large (L)</option>
                    <option value="XL">XL</option>
                    <option value="XXL">XXL</option>
                </select>

                <label>Quantity</label>

                <input
                    type="number"
                    name="quantity"
                    value="1"
                    min="1"
                    max="<?php echo max(1, (int)$product['stock']); ?>"
                    required
                >

                <button
                    type="submit"
                    name="add_to_cart"
                    <?php echo ((int)$product['stock'] < 1) ? 'disabled' : ''; ?>
                >
                    <?php echo ((int)$product['stock'] < 1) ? 'Out of Stock' : 'Add to Cart'; ?>
                </button>

            </form>

        </div>

    </div>

    <!-- Customer Reviews -->
    <div class="review-section">

        <h2>Customer Reviews & Ratings</h2>

        <p>
            Average Rating:
            <strong>
                <?php echo number_format($average_rating, 1); ?>/5
            </strong>
        </p>

        <p>
            Total Reviews: <?php echo $total_reviews; ?>
        </p>

        <a
            href="product_review.php?id=<?php echo (int)$product['id']; ?>"
            class="review-btn"
        >
            ⭐ Write a Review
        </a>

    </div>

    <a href="products.php" class="back-link">
        ← Back to Products
    </a>

</div>

</body>
</html>
