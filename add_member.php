<?php
require_once 'includes/functions.php';

$member = ['name' => '', 'email' => ''];
// Handle CREATE and UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = $_POST['id'];
        $sql = "UPDATE members SET name='$name', email='$email' WHERE id='$id'";
    } else {
        // Create
        $date = date('Y-m-d');
        $sql = "INSERT INTO members (name, email, registration_date) VALUES ('$name', '$email', '$date')";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: members.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Handle EDIT
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $sql = "SELECT * FROM members WHERE id='$id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $member = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($member['id']) ? 'Edit Member' : 'Add Member'; ?></title>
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
                <h1><?php echo isset($member['id']) ? 'Edit Member' : 'Add New Member'; ?></h1>
                <div class="hamburger">&#9776;</div>
            </header>
            
            <div class="form-container">
                <form action="add_member.php" method="POST">
                    <?php if (isset($member['id'])): ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($member['id']); ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($member['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($member['email']); ?>" required>
                    </div>
                    <button type="submit" class="btn"><?php echo isset($member['id']) ? 'Update Member' : 'Add Member'; ?></button>
                    <a href="members.php" class="btn" style="background-color: #555;">Cancel</a>
                </form>
            </div>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>
</html>