<?php
session_start();
require_once __DIR__ . '/config/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' ||
        $phone === '' || $password === '') {

        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Enter a valid email.";

    } elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters.";

    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO customers (name, email, phone, password)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ssss", $name, $email, $phone, $hash
        );

        try {
            $registered = mysqli_stmt_execute($stmt);
        } catch (mysqli_sql_exception $exception) {
            // MySQLi strict mode throws for duplicate emails instead of
            // returning false, so handle that case like other form errors.
            $registered = false;
            $duplicate_email = $exception->getCode() === 1062;
        }

        if ($registered) {
            mysqli_stmt_close($stmt);
            header("Location: login.php?registered=1");
            exit;
        } else {
            $message = (!empty($duplicate_email) || mysqli_stmt_errno($stmt) == 1062)
                ? "Email already registered."
                : "Registration failed. Please try again.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | StyleHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="auth-page">
    <section class="auth-visual">
        <a class="auth-brand" href="index.php">StyleHUB</a>
        <div class="auth-visual-copy">
            <p class="eyebrow">YOUR STYLE JOURNEY</p>
            <h1>Find your fit.<br><em>Make it yours.</em></h1>
            <p>Create an account to save your favourites, follow your orders and shop the looks you love.</p>
        </div>
        <span class="auth-visual-footer">Wear Your Style. Express Yourself.</span>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <p class="eyebrow">JOIN STYLEHUB</p>
            <h2>Create account</h2>
            <p class="auth-intro">A few details and you are ready to find your next favourite.</p>

            <?php if ($message !== '') { ?>
                <p class="auth-error" role="alert"><?php echo htmlspecialchars($message); ?></p>
            <?php } ?>

            <form method="POST" class="auth-form">
                <div class="auth-field">
                    <label for="register-name">Full name</label>
                    <input id="register-name" type="text" name="name" placeholder="Your name" autocomplete="name" required>
                </div>
                <div class="auth-field">
                    <label for="register-email">Email address</label>
                    <input id="register-email" type="email" name="email" placeholder="you@example.com" autocomplete="email" required>
                </div>
                <div class="auth-field">
                    <label for="register-phone">Phone</label>
                    <input id="register-phone" type="tel" name="phone" placeholder="Your phone number" autocomplete="tel" required>
                </div>
                <div class="auth-field">
                    <label for="register-password">Password</label>
                    <input id="register-password" type="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" minlength="8" required>
                </div>
                <button type="submit" class="auth-submit">Create my account <span aria-hidden="true">&#8594;</span></button>
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
            <a class="auth-home-link" href="index.php">&#8592; Back to StyleHub</a>
        </div>
    </section>
</main>

</body>
</html>

