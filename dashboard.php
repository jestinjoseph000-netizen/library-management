<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}
require_once 'includes/functions.php';

$overdue_loans = check_overdue_books($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Library Management</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <div class="hamburger">&#9776;</div>
            <h2>LMS</h2>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
                <li><a href="books.php"><i class="fas fa-book"></i> <span>Books</span></a></li>
                <li><a href="members.php"><i class="fas fa-users"></i> <span>Members</span></a></li>
                <li><a href="loans.php"><i class="fas fa-handshake"></i> <span>Loans</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>

            </ul>
        </aside>
        <main class="main-content">
            <header class="dashboard-header">
                <h1>Dashboard</h1>
                </header>

            <?php if (!empty($overdue_loans)): ?>
            <div class="notification-panel">
                <h3>Overdue Books (Attention Needed)</h3>
                <ul>
                    <?php foreach ($overdue_loans as $loan): ?>
                    <li>
                        <strong>Book:</strong> <?php echo htmlspecialchars($loan['title']); ?> |
                        <strong>Member:</strong> <?php echo htmlspecialchars($loan['name']); ?> |
                        <strong>Due Date:</strong> <?php echo htmlspecialchars($loan['due_date']); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="card-container">
                <div class="card">
                    <h3>Total Books</h3>
                    <p>
                        <?php
                        $result = $conn->query("SELECT COUNT(*) FROM books");
                        echo $result->fetch_row()[0];
                        ?>
                    </p>
                </div>
                <div class="card">
                    <h3>Available Books</h3>
                    <p>
                        <?php
                        $result = $conn->query("SELECT COUNT(*) FROM books WHERE is_available = 1");
                        echo $result->fetch_row()[0];
                        ?>
                    </p>
                </div>
                <div class="card">
                    <h3>Registered Members</h3>
                    <p>
                        <?php
                        $result = $conn->query("SELECT COUNT(*) FROM members");
                        echo $result->fetch_row()[0];
                        ?>
                    </p>
                </div>
                <div class="card">
                    <h3>Books on Loan</h3>
                    <p>
                        <?php
                        $result = $conn->query("SELECT COUNT(*) FROM loans WHERE return_date IS NULL");
                        echo $result->fetch_row()[0];
                        ?>
                    </p>
                </div>
            </div>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>
</html>