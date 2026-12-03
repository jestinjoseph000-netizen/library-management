<?php
require_once 'includes/functions.php';

$books = get_all_books($conn);
$members = get_all_members($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = $_POST['book_id'];
    $member_id = $_POST['member_id'];
    $issue_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime('+14 days')); // 2-week loan period

    // Check if the book is available
    $result = $conn->query("SELECT is_available FROM books WHERE id='$book_id'");
    $book_status = $result->fetch_assoc();

    if ($book_status['is_available']) {
        // Create loan
        $sql = "INSERT INTO loans (book_id, member_id, issue_date, due_date) VALUES ('$book_id', '$member_id', '$issue_date', '$due_date')";
        if ($conn->query($sql) === TRUE) {
            // Update book availability
            $conn->query("UPDATE books SET is_available = 0 WHERE id='$book_id'");
            header("Location: loans.php");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "<p style='color: red; padding: 10px; background-color: #333; border-radius: 10px;'>This book is not available.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>LMS</h2>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
                <li><a href="books.php"><i class="fas fa-book"></i> <span>Books</span></a></li>
                <li><a href="members.php"><i class="fas fa-users"></i> <span>Members</span></a></li>
                <li><a href="loans.php"><i class="fas fa-handshake"></i> <span>Loans</span></a></li>
            </ul>
        </aside>
        <main class="main-content">
            <header class="dashboard-header">
                <h1>Issue a Book</h1>
                <div class="hamburger">&#9776;</div>
            </header>
            
            <div class="form-container">
                <form action="issue_book.php" method="POST">
                    <div class="form-group">
                        <label for="book_id">Select Book</label>
                        <select id="book_id" name="book_id" required>
                            <?php foreach ($books as $book): ?>
                            <option value="<?php echo $book['id']; ?>" <?php echo $book['is_available'] ? '' : 'disabled'; ?>>
                                <?php echo htmlspecialchars($book['title']); ?> (<?php echo htmlspecialchars($book['author']); ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="member_id">Select Member</label>
                        <select id="member_id" name="member_id" required>
                            <?php foreach ($members as $member): ?>
                            <option value="<?php echo $member['id']; ?>">
                                <?php echo htmlspecialchars($member['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Issue Book</button>
                    <a href="loans.php" class="btn" style="background-color: #555;">Cancel</a>
                </form>
            </div>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>
</html>