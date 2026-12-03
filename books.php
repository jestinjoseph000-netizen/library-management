
 <?php
require_once 'includes/functions.php';

$books = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_query'])) {
    $books = search_books($conn, $_POST['search_query']);
} else {
    $books = get_all_books($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - Library Management</title>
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
                <h1>All Books</h1>
            </header>

            <div class="controls" style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                <a href="add_book.php" class="btn">Add New Book</a>
                <form action="books.php" method="POST" style="display: flex;">
                    <input type="text" name="search_query" placeholder="Search by title, author, or category" style="padding: 10px; border-radius: 15px; border: 1px solid #555; background-color: #333; color: #fff; width: 300px;">
                    <button type="submit" class="btn" style="margin-left: 10px;"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['id']); ?></td>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo htmlspecialchars($book['category_name']); ?></td>
                        <td>
                            <?php if ($book['is_available']): ?>
                                <span style="color: #4CAF50;">Available</span>
                            <?php else: ?>
                                <span style="color: #ff5252;">On Loan</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="add_book.php?edit_id=<?php echo $book['id']; ?>" class="btn" style="padding: 5px 10px;">Edit</a>
                            <a href="add_book.php?delete_id=<?php echo $book['id']; ?>" class="btn" style="padding: 5px 10px; background-color: #dc3545;" onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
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