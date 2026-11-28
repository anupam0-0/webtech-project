<?php
/**
 * Login Page
 *
 * Handles user authentication via email and password.
 * On success, sets session variables and redirects to the homepage.
 *
 * @package F1Store\Auth
 */

require_once "../config/database.php";
session_start();

/* ------------------------------------------------------------------ */
/*  Handle POST — Authenticate the user                                */
/* ------------------------------------------------------------------ */

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    /* Look up user by email */
    $sql    = "SELECT * FROM users WHERE email = '" . $conn->real_escape_string($email) . "'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        /* Verify the hashed password */
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            header("Location: ../index.php");
            exit();
        } else {
            $errorMessage = "Invalid password.";
        }
    } else {
        $errorMessage = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — F1 Store</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body class="auth-page auth-page--login">

    <form action="" method="POST" class="auth-form">
        <div class="auth-container">
            <h2>Login</h2>

            <?php if (isset($errorMessage)): ?>
                <p class="auth-error"><?php echo $errorMessage; ?></p>
            <?php endif; ?>

            <input type="email"    name="email"    required placeholder="Email">
            <input type="password" name="password" required placeholder="Password">
            <button type="submit">Login</button>

            <a href="register.php">Create an Account</a>
            <a href="../index.php">Back to Home</a>
        </div>
    </form>

</body>

</html>
