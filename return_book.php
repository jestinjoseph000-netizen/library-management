<?php
require_once 'includes/functions.php';

$loans_on_loan = [];
// --- CHANGE IS HERE: Added 'as book_title' and 'as member_name' to the SELECT statement ---
$result = $conn->query("SELECT l.id, b.title as book_title, m.name as member_name, l.issue_date, l.due_date
                        FROM loans l
                        JOIN books b ON l.book_id = b.id
                        JOIN members m ON l.member_id = m.id
                        WHERE l.return_date IS NULL");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $loans_on_loan[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loan_id = $_POST['loan_id'];
    $return_date = date('Y-m-d');
    
    // Update loan record
    $sql = "UPDATE loans SET return_date='$return_date' WHERE id='$loan_id'";
    if ($conn->query($sql) === TRUE) {
        // Get book_id from loan
        $result = $conn->query("SELECT book_id FROM loans WHERE id='$loan_id'");
        $book_id = $result->fetch_assoc()['book_id'];
        
        // Update book availability
        $conn->query("UPDATE books SET is_available = 1 WHERE id='$book_id'");
        header("Location: loans.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Book</title>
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
                <h1>Return a Book</h1>
                <div class="hamburger">&#9776;</div>
            </header>
            
            <div class="form-container">
                <form action="return_book.php" method="POST">
                    <div class="form-group">
                        <label for="loan_id">Select Loan to Return</label>
                        <select id="loan_id" name="loan_id" required>
                            <?php foreach ($loans_on_loan as $loan): ?>
                            <option value="<?php echo $loan['id']; ?>">
                                <?php echo htmlspecialchars($loan['book_title']) . " | " . htmlspecialchars($loan['member_name']) . " | Due: " . htmlspecialchars($loan['due_date']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Return Book</button>
                    <a href="loans.php" class="btn" style="background-color: #555;">Cancel</a>
                </form>
            </div>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>
</html>