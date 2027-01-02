<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Redirect if admin is already logged in
if (isset($_SESSION["admin_id"])) {
    header("Location: messages.php");
    exit;
}

$error = "";

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validate input
    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Search for the admin account
        $sql = "SELECT id, username, email, password
                FROM admins
                WHERE email = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("s", $email);

            $stmt->execute();

            // Retrieve the matching admin account
            $stmt->bind_result(
                $adminId,
                $adminUsername,
                $adminEmail,
                $hashedPassword
            );

            if ($stmt->fetch()) {

                // Verify the entered password
                if (password_verify($password, $hashedPassword)) {

                    // Create a new secure session ID
                    session_regenerate_id(true);

                    // Store admin information in session
                    $_SESSION["admin_id"] = $adminId;
                    $_SESSION["admin_username"] = $adminUsername;
                    $_SESSION["admin_email"] = $adminEmail;

                    $stmt->close();

                    // Redirect to admin dashboard
                    header("Location: messages.php");
                    exit;

                } else {

                    $error = "Incorrect email or password.";
                }

            } else {

                $error = "Incorrect email or password.";
            }

            $stmt->close();

        } else {

            $error = "Something went wrong. Please try again.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Biniyam Portfolio</title>

    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h1>Admin Login</h1>

            <p>Sign in to access your dashboard</p>

            <?php if (!empty($error)): ?>

                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <form action="login.php" method="POST">

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                </div>

                <button type="submit" name="login">
                    Login
                </button>

            </form>

        </div>

    </div>

</body>
</html>