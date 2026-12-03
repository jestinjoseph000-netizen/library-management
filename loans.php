<?php
require_once 'includes/functions.php';

$loans = get_all_loans($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans - Library Management</title>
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
                <h1>Book Loans</h1>
            </header>

            <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                <a href="issue_book.php" class="btn">Issue Book</a>
                <a href="return_book.php" class="btn" style="background-color: #4CAF50;">Return Book</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Loan ID</th>
                        <th>Book Title</th>
                        <th>Member Name</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($loans as $loan): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($loan['id']); ?></td>
                        <td><?php echo htmlspecialchars($loan['book_title']); ?></td>
                        <td><?php echo htmlspecialchars($loan['member_name']); ?></td>
                        <td><?php echo htmlspecialchars($loan['issue_date']); ?></td>
                        <td style="<?php echo (is_null($loan['return_date']) && strtotime($loan['due_date']) < time()) ? 'color: red; font-weight: bold;' : ''; ?>">
                            <?php echo htmlspecialchars($loan['due_date']); ?>
                        </td>
                        <td>
                            <?php echo $loan['return_date'] ? htmlspecialchars($loan['return_date']) : 'N/A'; ?>
                        </td>
                        <td>
                            <?php if (is_null($loan['return_date'])): ?>
                                <span style="color: <?php echo (strtotime($loan['due_date']) < time()) ? '#dc3545' : '#ffc107'; ?>">
                                    <?php echo (strtotime($loan['due_date']) < time()) ? 'Overdue' : 'On Loan'; ?>
                                </span>
                            <?php else: ?>
                                <span style="color: #4CAF50;">Returned</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>
</html>