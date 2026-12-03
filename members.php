<?php
require_once 'includes/functions.php';

$members = get_all_members($conn);

// Handle DELETE
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql = "DELETE FROM members WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        header("Location: members.php");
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
    <title>Members - Library Management</title>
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
                <h1>Library Members</h1>
            </header>

            <a href="add_member.php" class="btn" style="margin-bottom: 20px;">Add New Member</a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $member): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($member['id']); ?></td>
                        <td><?php echo htmlspecialchars($member['name']); ?></td>
                        <td><?php echo htmlspecialchars($member['email']); ?></td>
                        <td><?php echo htmlspecialchars($member['registration_date']); ?></td>
                        <td>
                            <a href="add_member.php?edit_id=<?php echo $member['id']; ?>" class="btn" style="padding: 5px 10px;">Edit</a>
                            <a href="members.php?delete_id=<?php echo $member['id']; ?>" class="btn" style="padding: 5px 10px; background-color: #dc3545;" onclick="return confirm('Are you sure you want to delete this member?');">Delete</a>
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