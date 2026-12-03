<?php
require_once 'connect.php';

// Function to fetch all books
function get_all_books($conn) {
    $sql = "SELECT b.id, b.title, b.author, c.category_name, b.is_available
            FROM books b
            JOIN categories c ON b.category_id = c.id
            ORDER BY b.title";
    $result = $conn->query($sql);
    $books = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $books[] = $row;
        }
    }
    return $books;
}

// Function to fetch all members
function get_all_members($conn) {
    $sql = "SELECT id, name, email, registration_date FROM members ORDER BY name";
    $result = $conn->query($sql);
    $members = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $members[] = $row;
        }
    }
    return $members;
}

// Function to get all loans
function get_all_loans($conn) {
    $sql = "SELECT l.id, b.title as book_title, m.name as member_name, l.issue_date, l.due_date, l.return_date
            FROM loans l
            JOIN books b ON l.book_id = b.id
            JOIN members m ON l.member_id = m.id
            ORDER BY l.issue_date DESC";
    $result = $conn->query($sql);
    $loans = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $loans[] = $row;
        }
    }
    return $loans;
}

// Function to check for overdue books
function check_overdue_books($conn) {
    $today = date('Y-m-d');
    $sql = "SELECT l.id, b.title, m.name, l.due_date
            FROM loans l
            JOIN books b ON l.book_id = b.id
            JOIN members m ON l.member_id = m.id
            WHERE l.due_date < '$today' AND l.return_date IS NULL";
    $result = $conn->query($sql);
    $overdue_loans = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $overdue_loans[] = $row;
        }
    }
    return $overdue_loans;
}

// Function to handle searches
function search_books($conn, $query) {
    $query = $conn->real_escape_string($query);
    $sql = "SELECT b.id, b.title, b.author, c.category_name, b.is_available
            FROM books b
            JOIN categories c ON b.category_id = c.id
            WHERE b.title LIKE '%$query%' OR b.author LIKE '%$query%' OR c.category_name LIKE '%$query%'";
    $result = $conn->query($sql);
    $books = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $books[] = $row;
        }
    }
    return $books;
}
?>