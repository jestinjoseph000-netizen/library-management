# Library Management System

A lightweight, web-based Library Management System built with PHP and MySQL to streamline library operations, cataloging, membership, and book circulation tracking.

---

## Features

* **Authentication & Security:** Secure session-based admin login/logout workflow.


* **Dashboard:** Centralized overview of library statistics, active book loans, and system activities.


* **Book Management:**
* View full catalog of books.


* Add new books with detailed metadata (title, author, category, copies).




* **Member Management:**
* View registered library members.


* Register new members with contact and membership details.




* **Circulation & Loan Tracking:**
* **Issue Books:** Issue available books to registered members with return due dates.


* **Return Books:** Process book returns and update available inventory.


* **Active Loans:** Track all ongoing book loans and due date records.





---

## Default Admin Credentials

Use the following credentials to access the administrative dashboard:

* **Username:** `jestin`
* **Password:** `jestin123`

---

## Tech Stack

* **Backend:** PHP (Procedural/Object-Oriented with MySQLi)


* **Database:** MySQL / MariaDB


* **Frontend:** HTML5, CSS3, JavaScript


* **Local Server Environment:** WampServer / XAMPP / Laragon

---

## Project Structure

```text
library-system/
│
├── includes/
│   ├── connect.php         # Database connection configuration
│   └── functions.php       # Reusable helper functions & query handlers
│
├── css/
│   └── style.css           # Application styling
├── js/
│   └── script.js           # Client-side validation & interactivity
├── img/
│   └── library-image.jpg   # Application assets
│
├── add_book.php            # Add new book catalog entry
├── add_member.php          # Add new library member
├── books.php               # Browse book inventory
├── dashboard.php           # Main administrative dashboard
├── index.php               # Application entry point / redirect
├── issue_book.php          # Book issuing form & handler
├── loans.php               # Active book loans view
├── login.php               # Admin authentication page
├── logout.php              # Session termination & sign-out
├── members.php             # View registered members list
├── return_book.php         # Process book returns
└── library_db.sql          # Database schema and sample data

```



---

## Installation & Setup

### Prerequisites

* A local server stack like **WampServer**, **XAMPP**, or **Laragon** with PHP 7.4+ or PHP 8.x and MySQL/MariaDB installed.

### 1. Place the Project in Your Web Root

Copy or extract the `library-system` folder into your local web root:

* **WampServer:** `C:\wamp64\www\library-system\`
* **XAMPP:** `C:\xampp\htdocs\library-system\`

### 2. Import the Database

1. Start your local server stack (Apache & MySQL services).
2. Open your web browser and go to phpMyAdmin:
```text
http://localhost/phpmyadmin/

```


3. Click **New** in the left sidebar and create a database named:
```text
library_db

```


4. Select the newly created `library_db` database and click the **Import** tab.
5. Click **Choose File**, select `library_db.sql` located inside the project root, and click **Import** at the bottom.



### 3. Configure Database Connection

Open `includes/connect.php` in your code editor and verify your database credentials:

```php
<?php
$servername = "127.0.0.1";
$username   = "root";
$password   = "";        // Set your MySQL root password (default is empty in WampServer)
$dbname     = "library_db";
$port       = 3306;      // Use 3306 or 3307 depending on your active MySQL/MariaDB port

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

```

### 4. Run the Application

Open your browser and navigate to:

```text
http://localhost/library-system/

```

Log in using the default admin credentials listed above to access the dashboard.