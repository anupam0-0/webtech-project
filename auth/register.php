<?php
/**
 * Registration Page
 *
 * Handles new user sign-up. Validates that the email is unique,
 * hashes the password with bcrypt, and stores the new user record.
 *
 * @package F1Store\Auth
 */

require_once "../config/database.php";

/* ------------------------------------------------------------------ */
/*  Handle POST — Register a new user                                  */
/* ------------------------------------------------------------------ */

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    /* Check for duplicate email */
    $checkSql = "SELECT id FROM users WHERE email = '" . $conn->real_escape_string($email) . "'";
    $result   = $conn->query($checkSql);

    if ($result->num_rows > 0) {
        $errorMessage = "An account with that email already exists.";
    } else {
        /* Insert the new user */
        $insertSql = "INSERT INTO users (name, email, password)
                      VALUES ('" . $conn->real_escape_string($name) . "',
                              '" . $conn->real_escape_string($email) . "',
                              '$password')";

        if ($conn->query($insertSql) === true) {
            header("Location: login.php");
            exit();
        } else {
            $errorMessage = "Registration failed: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — F1 Store</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body class="auth-page auth-page--register">

    <form action="" method="POST" class="auth-form">
        <div class="auth-container">
            <h2>Create Account</h2>

            <?php if (isset($errorMessage)): ?>
                <p class="auth-error"><?php echo $errorMessage; ?></p>
            <?php endif; ?>

            <input type="text"     name="name"     required placeholder="Full Name">
            <input type="email"    name="email"    required placeholder="Email">
            <input type="password" name="password" required placeholder="Password">
            <button type="submit">Register</button>

            <a href="login.php">Already have an account? Login</a>
            <a href="../index.php">Back to Home</a>
        </div>
    </form>

</body>

</html>
