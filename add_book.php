<?php
require_once 'includes/functions.php';

$book = ['title' => '', 'author' => '', 'category_id' => ''];
$categories = [];
$result = $conn->query("SELECT id, category_name FROM categories");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Handle CREATE and UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category_id = $_POST['category_id'];
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = $_POST['id'];
        $sql = "UPDATE books SET title='$title', author='$author', category_id='$category_id' WHERE id='$id'";
    } else {
        // Create
        $sql = "INSERT INTO books (title, author, category_id) VALUES ('$title', '$author', '$category_id')";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: books.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Handle EDIT
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $sql = "SELECT * FROM books WHERE id='$id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();
    }
}

// Handle DELETE
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql = "DELETE FROM books WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        header("Location: books.php");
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
    <title><?php echo isset($book['id']) ? 'Edit Book' : 'Add Book'; ?></title>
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
                <h1><?php echo isset($book['id']) ? 'Edit Book' : 'Add New Book'; ?></h1>
                <div class="hamburger">&#9776;</div>
            </header>
            
            <div class="form-container">
                <form action="add_book.php" method="POST">
                    <?php if (isset($book['id'])): ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($book['id']); ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="author">Author</label>
                        <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select id="category_id" name="category_id" required>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo ($book['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn"><?php echo isset($book['id']) ? 'Update Book' : 'Add Book'; ?></button>
                    <a href="books.php" class="btn" style="background-color: #555;">Cancel</a>
                </form>
            </div>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>
</html>