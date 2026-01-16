<?php
session_start();
include '../db_connect.php';

// SECURITY CHECK
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// --- 1. HANDLE DELETE ACTIONS (STUDENTS & BOOKS) ---

// A. DELETE STUDENT
if (isset($_GET['action']) && $_GET['action'] == 'delete_student' && isset($_GET['id'])) {
    $delete_id = $_GET['id'];

    // Check if they have ACTIVE books
    $check_issues = "SELECT * FROM issued_books WHERE student_id = '$delete_id' AND status = 'Issued'";
    $issue_result = $conn->query($check_issues);

    if ($issue_result->num_rows > 0) {
        $message = "Error: Cannot delete Student $delete_id. They still have books issued! Return them first.";
    } else {
        // Delete history & student
        $conn->query("DELETE FROM issued_books WHERE student_id = '$delete_id'");
        $sql_delete = "DELETE FROM students WHERE student_id = '$delete_id'";

        if ($conn->query($sql_delete) === TRUE) {
            $message = "Student $delete_id deleted successfully.";
        } else {
            $message = "Error deleting student: " . $conn->error;
        }
    }
}

// B. DELETE BOOK (NEW CODE)
if (isset($_GET['action']) && $_GET['action'] == 'delete_book' && isset($_GET['id'])) {
    $delete_book_id = $_GET['id'];

    // Check if the book is currently ISSUED
    $check_book_issues = "SELECT * FROM issued_books WHERE book_id = '$delete_book_id' AND status = 'Issued'";
    $book_issue_result = $conn->query($check_book_issues);

    if ($book_issue_result->num_rows > 0) {
        $message = "Error: Cannot delete Book ID $delete_book_id. It is currently issued to a student!";
    } else {
        // Delete history first (active or returned logs for this book)
        $conn->query("DELETE FROM issued_books WHERE book_id = '$delete_book_id'");

        // Delete the book record
        $sql_delete_book = "DELETE FROM books WHERE book_id = '$delete_book_id'";

        if ($conn->query($sql_delete_book) === TRUE) {
            $message = "Book ID $delete_book_id deleted successfully.";
        } else {
            $message = "Error deleting book: " . $conn->error;
        }
    }
}

// --- 2. FETCH DASHBOARD STATS ---
$sql_books = "SELECT COUNT(*) as total_books FROM books";
$books_count = $conn->query($sql_books)->fetch_assoc()['total_books'];

$sql_issued = "SELECT COUNT(*) as total_issued FROM issued_books WHERE status = 'Issued'";
$issued_count = $conn->query($sql_issued)->fetch_assoc()['total_issued'];

$sql_students = "SELECT COUNT(*) as total_students FROM students";
$students_count = $conn->query($sql_students)->fetch_assoc()['total_students'];

// --- 3. HANDLE VIEW TOGGLES ---
$view_section = "";
$table_result = null;

if (isset($_GET['view'])) {
    $view_section = $_GET['view'];

    if ($view_section == 'books') {
        $sql_all_books = "SELECT * FROM books ORDER BY book_id ASC";
        $table_result = $conn->query($sql_all_books);
    } elseif ($view_section == 'students') {
        $sql_all_students = "SELECT * FROM students ORDER BY student_id ASC";
        $table_result = $conn->query($sql_all_students);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f1e3e3;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("../assets/books.jpg");
            background-size: cover;
            opacity: 0.4;
            z-index: -1;
            position: fixed;
        }

        .header {
            background-color: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
        }

        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }

        .container {
            padding: 20px;
            max-width: 1000px;
            margin: auto;
            padding-bottom: 50px;
        }

        .alert {
            padding: 15px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: #efe1e1;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .card h3 {
            margin: 0;
            color: #6e6868;
            font-size: 16px;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
            margin: 10px 0 0;
            color: #28a745;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .action-box {
            background: linear-gradient(white, pink, yellow);
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: 0.3s;
        }

        .action-box:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 16px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #545b62;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 50px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .close-btn {
            float: right;
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>📖 Library Admin Panel</h1>
        <div>
            <span>Welcome, <?php echo $_SESSION['admin_name']; ?> | </span>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">

        <?php if ($message != ""): ?>
            <div class="alert <?php echo (strpos($message, 'Error') === false) ? 'success' : ''; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="card">
                <h3>Total Books</h3>
                <p><?php echo $books_count; ?></p>
            </div>
            <div class="card">
                <h3>Books Currently Issued</h3>
                <p><?php echo $issued_count; ?></p>
            </div>
            <div class="card">
                <h3>Total Students</h3>
                <p><?php echo $students_count; ?></p>
            </div>
        </div>

        <hr>

        <h2 style="color: #3b2929; font-size: 50px;">Manage Library 📖</h2>

        <div class="actions-grid">
            <div class="action-box">
                <h2>Manage Books</h2>
                <p>Add new books or update stock.</p>
                <a href="add_book.php" class="btn">Add New Book</a>
                <br>
                <a href="admin_dashboard.php?view=books" class="btn-secondary">View / Remove Books</a>
            </div>

            <div class="action-box">
                <h2>Issue / Return</h2>
                <p>Issue a book to a student or accept a return.</p>
                <a href="issue_book.php" class="btn">Issue Book</a>
                <br>
                <a href="return_book.php" class="btn-secondary">Return Book</a>
            </div>

            <div class="action-box">
                <h2>Students</h2>
                <p>Manage student records.</p>
                <a href="add_student.php" class="btn">Add Student</a>
                <br>
                <a href="admin_dashboard.php?view=students" class="btn-secondary">View / Remove Students</a>
            </div>
        </div>

        <?php if ($view_section == 'books'): ?>
            <div class="table-container" id="dataTable">
                <a href="admin_dashboard.php" class="close-btn">X Close</a>
                <h2>Complete Book Inventory</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Total</th>
                            <th>Issued</th>
                            <th>Available</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($table_result && $table_result->num_rows > 0) {
                            while ($row = $table_result->fetch_assoc()) {
                                $issued = $row['quantity'] - $row['available_quantity'];
                                $avail = $row['available_quantity'];
                                echo "<tr>";
                                echo "<td>" . $row['book_id'] . "</td>";
                                echo "<td>" . $row['book_name'] . "</td>";
                                echo "<td>" . $row['author'] . "</td>";
                                echo "<td>" . $row['quantity'] . "</td>";
                                echo "<td style='color:blue; font-weight:bold;'>" . $issued . "</td>";
                                echo "<td style='color:green; font-weight:bold;'>" . $avail . "</td>";

                                // NEW DELETE BUTTON
                                echo "<td>";
                                echo "<a href='admin_dashboard.php?view=books&action=delete_book&id=" . $row['book_id'] . "' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this book? This will also clear its history.\");'>Remove Book</a>";
                                echo "</td>";

                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center;'>No books found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <script>window.scrollTo(0, document.body.scrollHeight);</script>
        <?php endif; ?>

        <?php if ($view_section == 'students'): ?>
            <div class="table-container" id="dataTable">
                <a href="admin_dashboard.php" class="close-btn">X Close</a>
                <h2>Registered Students</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($table_result && $table_result->num_rows > 0) {
                            while ($row = $table_result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['student_id'] . "</td>";
                                echo "<td>" . $row['name'] . "</td>";
                                echo "<td>" . $row['email'] . "</td>";
                                echo "<td>";
                                echo "<a href='admin_dashboard.php?view=students&action=delete_student&id=" . $row['student_id'] . "' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this student? This will also clear their history.\");'>Remove Student</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align:center;'>No students found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <script>window.scrollTo(0, document.body.scrollHeight);</script>
        <?php endif; ?>

    </div>

</body>

</html>