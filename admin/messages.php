<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

$adminUsername = $_SESSION["admin_username"] ?? "Admin";

$sql = "SELECT id, name, email, message, created_at
        FROM messages
        ORDER BY created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving messages: " . $conn->error);
}

$totalMessages = $result->num_rows;

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages | Biniyam Portfolio</title>
    <link rel="stylesheet" href="messages.css">
</head>
<body>

    <!-- Dashboard Header -->
    <header class="dashboard-header">
        <h2>Biniyam Portfolio Admin</h2>

        <div class="admin-info">
            <span>Welcome, <?= e($adminUsername) ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <!-- Dashboard Content -->
    <main class="dashboard-container">

        <div class="page-heading">
            <h1>Contact Messages</h1>
            <p>View messages submitted through your portfolio website.</p>
        </div>

        <!-- Total Messages -->
        <div class="summary-card">
            <p>Total Messages</p>
            <h2><?= $totalMessages ?></h2>
        </div>

        <!-- Messages Table -->
        <section class="messages-section">
            <h2>Received Messages</h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date Received</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($totalMessages > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($row["id"]) ?></td>
                                    <td><?= e($row["name"]) ?></td>
                                    <td><?= e($row["email"]) ?></td>
                                    <td class="message-content"><?= e($row["message"]) ?></td>
                                    <td><?= e($row["created_at"]) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-message">
                                    No contact messages have been received yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="dashboard-footer">
        Portfolio Administration &copy; <?= date("Y") ?>
    </footer>

</body>
</html>

<?php
$result->free();
$conn->close();
?>