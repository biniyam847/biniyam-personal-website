<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$messageId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$messageId || $messageId < 1) {
    header("Location: messages.php");
    exit;
}

$sql = "SELECT id, name, email, message, created_at
        FROM messages
        WHERE id = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Something went wrong. Please try again.");
}

$stmt->bind_param("i", $messageId);
$stmt->execute();

$stmt->bind_result($id, $name, $email, $message, $createdAt);

if (!$stmt->fetch()) {
    $stmt->close();
    $conn->close();
    header("Location: messages.php");
    exit;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message | Biniyam Portfolio</title>
    <link rel="stylesheet" href="messages.css">
</head>
<body>
    <header class="dashboard-header">
        <h2>Biniyam Portfolio Admin</h2>
        <div class="admin-info">
            <span>Welcome, <?= e($_SESSION["admin_username"] ?? "Admin") ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <main class="dashboard-container">
        <div class="page-heading">
            <h1>Message Details</h1>
            <p>Read the complete message sent through your portfolio.</p>
        </div>

        <section class="messages-section">
            <h2>Message Information</h2>

            <div class="message-details">
                <p><strong>Name:</strong> <?= e($name) ?></p>
                <p><strong>Email:</strong> <?= e($email) ?></p>
                <p><strong>Date Received:</strong> <?= e($createdAt) ?></p>
                <div class="full-message">
                    <strong>Message:</strong>
                    <p><?= e($message) ?></p>
                </div>
            </div>

            <a href="messages.php" class="back-btn">Back to Messages</a>
        </section>
    </main>

    <footer class="dashboard-footer">
        Portfolio Administration &copy; <?= date("Y") ?>
    </footer>
</body>
</html>