<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

$adminUsername = $_SESSION["admin_username"] ?? "Admin";

$sql = "SELECT id, name, email, created_at
        FROM messages
        ORDER BY created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving messages: " . $conn->error);
}

$totalMessages = $result->num_rows;
$status = $_GET["status"] ?? "";
$feedback = "";

if ($status === "deleted") {
    $feedback = "Message deleted successfully.";
} elseif ($status === "error") {
    $feedback = "Unable to delete the message. Please try again.";
}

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
    <header class="dashboard-header">
        <h2>Biniyam Portfolio Admin</h2>
        <div class="admin-info">
            <span>Welcome, <?= e($adminUsername) ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>
    <?php if (!empty($feedback)): ?>
    <div class="feedback-message">
        <?= e($feedback) ?>
    </div>
<?php endif; ?>

    <main class="dashboard-container">
        <div class="page-heading">
            <h1>Contact Messages</h1>
            <p>View messages submitted through your portfolio website.</p>
        </div>

        <div class="summary-card">
            <p>Total Messages</p>
            <h2><?= $totalMessages ?></h2>
        </div>

        <section class="messages-section">
            <h2>Received Messages</h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Date Received</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($totalMessages > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($row["id"]) ?></td>
                                    <td><?= e($row["name"]) ?></td>
                                    <td><?= e($row["email"]) ?></td>
                                    <td><?= e($row["created_at"]) ?></td>
                                    <td class="action-buttons">
    <a href="view-message.php?id=<?= (int) $row["id"] ?>" class="view-btn">
        View
    </a>

    <form action="delete-message.php" method="POST" class="delete-form">
    <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
    <button type="button" class="delete-btn open-delete-modal">
        Delete
    </button>
</form>
</td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty-message">
                                    No contact messages have been received yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="dashboard-footer">
        Portfolio Administration &copy; <?= date("Y") ?>
    </footer>
    <div class="modal-overlay" id="deleteModal">
    <div class="modal-card">
        <div class="modal-icon">
            <i class="fa-solid fa-trash"></i>
        </div>
        <h2>Delete Message?</h2>
        <p>Are you sure you want to delete this message? This action cannot be undone.</p>
        <div class="modal-actions">
            <button type="button" class="cancel-btn" id="cancelDelete">
                Cancel
            </button>
            <button type="button" class="confirm-delete-btn" id="confirmDelete">
                Delete Message
            </button>
        </div>
    </div>
</div>

<script src="messages.js"></script>
</body>
</html>

<?php
$result->free();
$conn->close();
?>