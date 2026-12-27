<?php
$conn = mysqli_init();
mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
mysqli_real_connect($conn, "localhost", "root", "1234", "stylehub");

if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

function product_image_src($image) {
    $image = trim((string) $image);
    if (preg_match('/^https?:\/\//i', $image)) {
        return $image;
    }
    return 'images/' . rawurlencode(basename($image));
}
