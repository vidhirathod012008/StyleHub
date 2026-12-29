<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/db.php';

// Search
$search = trim($_GET['search'] ?? '');

// Category filter
$category = trim($_GET['category'] ?? '');
$showCategoryChooser = isset($_GET['choose_category']);

// Fetch categories
$catResult = mysqli_query(
    $conn,
    "SELECT * FROM categories
     WHERE category_name LIKE 'Men - %' OR category_name LIKE 'Women - %'
     ORDER BY category_name"
);

// Fetch products
$sql = "SELECT p.*, c.category_name
        FROM products p
        LEFT JOIN categories c
        ON p.category_id = c.id
        WHERE p.name LIKE ?
        AND LOWER(COALESCE(c.category_name, '')) <> 'accessories'";

if ($category !== '') {
        $sql .= " AND (LOWER(c.category_name) = LOWER(?)
                  OR LOWER(c.category_name) LIKE CONCAT(LOWER(?), ' - %'))";
}

$stmt = mysqli_prepare($conn, $sql);

$searchTerm = "%" . $search . "%";

if ($category !== '') {
        mysqli_stmt_bind_param($stmt, "sss", $searchTerm, $category, $category);
} else {
    mysqli_stmt_bind_param(
        $stmt, "s", $searchTerm
    );
}

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>StyleHub | Products</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'header.php'; ?>



<section class="shop-section">

    <?php if ($showCategoryChooser) { ?>
        <div class="collection-chooser">
            <p class="eyebrow">CONTINUE SHOPPING</p>
            <h1>Choose your collection</h1>
            <p>Pick a department to explore the latest styles.</p>
            <div class="collection-choices">
                <a class="collection-choice collection-choice-men" href="products.php?category=Men">
                    <span class="collection-choice-kicker">THE COLLECTION</span>
                    <strong>Men</strong>
                    <span class="collection-choice-link">Explore Men <b aria-hidden="true">&#8594;</b></span>
                </a>
                <a class="collection-choice collection-choice-women" href="products.php?category=Women">
                    <span class="collection-choice-kicker">THE COLLECTION</span>
                    <strong>Women</strong>
                    <span class="collection-choice-link">Explore Women <b aria-hidden="true">&#8594;</b></span>
                </a>
            </div>
        </div>
    <?php } else { ?>
    <h1>Our Collection</h1>

    <p>Discover Your Perfect Fashion</p>

    <!-- Search Form -->
    <form method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search clothes..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>

    </form>

    <!-- Category Filter -->
    <div class="filter">

        <?php
        $productCategories = [
            'Men' => ['Shirt', 'T-Shirt', 'Jeans-Cargo', 'Kurta-Payjama', 'Blazer'],
            'Women' => ['Shirt', 'T-Shirt', 'Jeans-Cargo', 'Kurti', 'Gown']
        ];
        $selectedGroup = $category;
        if (strpos($category, 'Men - ') === 0) { $selectedGroup = 'Men'; }
        if (strpos($category, 'Women - ') === 0) { $selectedGroup = 'Women'; }
        $visibleCategories = isset($productCategories[$selectedGroup])
            ? [$selectedGroup => $productCategories[$selectedGroup]]
            : $productCategories;
        foreach ($visibleCategories as $group => $subcategories):
        ?>
            <a class="category-group" href="products.php?category=<?= rawurlencode($group) ?>">
                <?= htmlspecialchars($group, ENT_QUOTES, 'UTF-8') ?>
            </a>
            <?php foreach ($subcategories as $subcategory):
                $categoryName = $group . ' - ' . $subcategory;
            ?>
                <a href="products.php?category=<?= rawurlencode($categoryName) ?>">
                    <?= htmlspecialchars($subcategory, ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>

    </div>

    <!-- Product Display -->
    <div class="product-container">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="product-card">

                    <img
                        src="<?php echo htmlspecialchars(product_image_src($row['image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                        referrerpolicy="no-referrer"
                        alt="<?php
                        echo htmlspecialchars($row['name']);
                        ?>"
                    >

                    <h3>
                        <?php
                        echo htmlspecialchars($row['name']);
                        ?>
                    </h3>

                    <p>
                        ₹<?php
                        echo number_format((float)$row['price'], 2);
                        ?>
                    </p>

                    <small>
                        Category:
                        <?php
                        echo htmlspecialchars(
                            $row['category_name'] ?? 'Other'
                        );
                        ?>
                    </small>

                    <p>
                        Stock: <?php echo (int)$row['stock']; ?>
                    </p>

                    <a class="details-btn"
                       href="product_details_new.php?id=<?php
                       echo (int)$row['id'];
                       ?>">
                        View Details
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <h2>No Products Found!</h2>

        <?php } ?>

    </div>
    <?php } ?>

</section>

<?php include 'footer.php'; ?>



</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
