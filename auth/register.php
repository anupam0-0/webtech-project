<?php
/**
 * Registration Page
 *
 * Handles new user sign-up with CSRF protection, input validation,
 * prepared statements, and bcrypt password hashing.
 *
 * @package F1Store\Auth
 */

require_once '../config/bootstrap.php';

/* Redirect already-authenticated users */
if (isLoggedIn()) {
    header('Location: ../index.php');
    exit();
}

$errorMessage = null;

/* ------------------------------------------------------------------ */
/*  Handle POST — Register a new user                                  */
/* ------------------------------------------------------------------ */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();

    $name        = trim((string) ($_POST['name'] ?? ''));
    $email       = trim((string) ($_POST['email'] ?? ''));
    $rawPassword = (string) ($_POST['password'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $errorMessage = 'Please enter a valid full name (max 100 characters).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $errorMessage = 'Please enter a valid email address.';
    } elseif (strlen($rawPassword) < 8) {
        $errorMessage = 'Password must be at least 8 characters long.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();

        if ($exists) {
            $errorMessage = 'An account with that email already exists.';
        } else {
            $hashedPassword = password_hash($rawPassword, PASSWORD_DEFAULT);

            $insertStmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $insertStmt->bind_param('sss', $name, $email, $hashedPassword);

            if ($insertStmt->execute()) {
                $insertStmt->close();
                header('Location: login.php');
                exit();
            }

            error_log('User registration failed: ' . $insertStmt->error);
            $insertStmt->close();
            $errorMessage = 'Registration failed. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — <?php echo e(SITE_NAME); ?></title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body class="auth-page auth-page--register">

    <form action="" method="POST" class="auth-form">
        <?php echo csrfField(); ?>
        <div class="auth-container">
            <h2>Create Account</h2>

            <?php if ($errorMessage !== null): ?>
                <p class="auth-error"><?php echo e($errorMessage); ?></p>
            <?php endif; ?>

            <input type="text"     name="name"     required placeholder="Full Name" autocomplete="name">
            <input type="email"    name="email"    required placeholder="Email"     autocomplete="email">
            <input type="password" name="password" required placeholder="Password (min 8 chars)" minlength="8" autocomplete="new-password">
            <button type="submit">Register</button>

            <a href="login.php">Already have an account? Login</a>
            <a href="../index.php">Back to Home</a>
        </div>
    </form>

</body>

</html>
