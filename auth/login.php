<?php
/**
 * Login Page
 *
 * Handles user authentication via email and password using prepared
 * statements, CSRF protection, and session ID regeneration.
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
/*  Handle POST — Authenticate the user                                */
/* ------------------------------------------------------------------ */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();

    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $errorMessage = 'Please enter both email and password.';
    } else {
        $stmt = $conn->prepare('SELECT id, name, password FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        /* Use a generic error message to prevent user enumeration */
        if ($user && password_verify($password, $user['password'])) {
            /* Regenerate session ID to prevent session fixation */
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header('Location: ../index.php');
            exit();
        }

        $errorMessage = 'Invalid email or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?php echo e(SITE_NAME); ?></title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body class="auth-page auth-page--login">

    <form action="" method="POST" class="auth-form">
        <?php echo csrfField(); ?>
        <div class="auth-container">
            <h2>Login</h2>

            <?php if ($errorMessage !== null): ?>
                <p class="auth-error"><?php echo e($errorMessage); ?></p>
            <?php endif; ?>

            <input type="email"    name="email"    required placeholder="Email" autocomplete="email">
            <input type="password" name="password" required placeholder="Password" autocomplete="current-password">
            <button type="submit">Login</button>

            <a href="register.php">Create an Account</a>
            <a href="../index.php">Back to Home</a>
        </div>
    </form>

</body>

</html>
