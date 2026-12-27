<?php
session_start();
require_once __DIR__ . '/config/db.php';

$message = "";

if (isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT id, name, email, password
            FROM customers WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $customer = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if ($customer && password_verify($password, $customer['password'])) {

        session_regenerate_id(true);

        $_SESSION['customer_id'] = $customer['id'];
        $_SESSION['customer_name'] = $customer['name'];
        $_SESSION['customer_email'] = $customer['email'];

        header("Location: index.php");
        exit;

    } else {
        $message = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | StyleHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="auth-page">
    <section class="auth-visual">
        <a class="auth-brand" href="index.php">StyleHUB</a>
        <div class="auth-visual-copy">
            <p class="eyebrow">WELCOME BACK</p>
            <h1>Your style,<br><em>your story.</em></h1>
            <p>Sign in to discover new looks, track your orders and shop your favourites.</p>
        </div>
        <span class="auth-visual-footer">Wear Your Style. Express Yourself.</span>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <p class="eyebrow">CUSTOMER ACCOUNT</p>
            <h2>Welcome back</h2>
            <p class="auth-intro">Enter your details to access your StyleHub account.</p>

            <?php if (isset($_GET['registered'])) { ?>
                <p class="auth-success">Account created successfully. Please login.</p>
            <?php } ?>
            <?php if ($message !== '') { ?>
                <p class="auth-error"><?php echo htmlspecialchars($message); ?></p>
            <?php } ?>

            <form method="POST" class="auth-form">
                <div class="auth-field">
                    <label for="login-email">Email Address</label>
                    <input id="login-email" type="email" name="email" placeholder="you@example.com" autocomplete="email" required>
                </div>
                <div class="auth-field">
                    <label for="login-password">Password</label>
                    <input id="login-password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="auth-submit">Login to Account <span>→</span></button>
            </form>

            <p class="auth-switch">New customer? <a href="register.php">Create an account</a></p>
            <a class="auth-home-link" href="index.php">← Back to StyleHub</a>
        </div>
    </section>
</main>

</body>
</html>
