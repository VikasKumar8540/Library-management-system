<?php
session_start();
include '../db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// HANDLE FORM SUBMISSION (ISSUING THE BOOK)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $issue_date = date('Y-m-d'); // Current Date

    // CHECK: DOES STUDENT ALREADY HAVE THIS BOOK? (The Fix)
    $check_duplicate = "SELECT * FROM issued_books 
                        WHERE student_id = '$student_id' 
                        AND book_id = '$book_id' 
                        AND status = 'Issued'";

    $dup_result = $conn->query($check_duplicate);

    if ($dup_result->num_rows > 0) {
        $message = "Error: This student has already issued this book and hasn't returned it yet!";
    } else {
        // CHECK: IS BOOK IN STOCK?
        $check_stock = "SELECT available_quantity FROM books WHERE book_id = '$book_id'";
        $stock_result = $conn->query($check_stock);
        $stock_row = $stock_result->fetch_assoc();

        if ($stock_row['available_quantity'] > 0) {

            // Insert into issued_books
            $sql_issue = "INSERT INTO issued_books (book_id, student_id, issue_date, status) 
                          VALUES ('$book_id', '$student_id', '$issue_date', 'Issued')";

            if ($conn->query($sql_issue) === TRUE) {

                // Decrease Book Quantity
                $sql_update = "UPDATE books SET available_quantity = available_quantity - 1 WHERE book_id = '$book_id'";
                $conn->query($sql_update);

                $message = "Book Issued Successfully! Inventory Updated.";
            } else {
                $message = "Error issuing book: " . $conn->error;
            }

        } else {
            $message = "Error: This book is currently out of stock!";
        }
    }
}

// FETCH DATA FOR DROPDOWNS
$students_sql = "SELECT student_id, name FROM students";
$students_result = $conn->query($students_sql);

// Fetch Only Available Books
$books_sql = "SELECT book_id, book_name, available_quantity FROM books WHERE available_quantity > 0";
$books_result = $conn->query($books_sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Issue Book</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #716f6fff;
            padding: 20px;
        }

         body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("../assets/library2.jpg");
            background-size: cover;
            opacity: 0.4;
            z-index: -1;
            position: fixed;
        }

        .container {
            max-width: 500px;
            margin: 70px auto;
            background: #b3a8a8;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        select,
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .msg {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Issue a Book</h2>

        <?php if ($message != ""): ?>
            <div class="msg <?php echo (strpos($message, 'Error') !== false) ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Select Student:</label>
            <select name="student_id" required>
                <option value="">-- Select Student --</option>
                <?php
                if ($students_result->num_rows > 0) {
                    while ($row = $students_result->fetch_assoc()) {
                        echo "<option value='" . $row['student_id'] . "'>" . $row['student_id'] . " - " . $row['name'] . "</option>";
                    }
                } else {
                    echo "<option value=''>No Students Found</option>";
                }
                ?>
            </select>

            <label>Select Book:</label>
            <select name="book_id" required>
                <option value="">-- Select Book --</option>
                <?php
                if ($books_result->num_rows > 0) {
                    while ($row = $books_result->fetch_assoc()) {
                        echo "<option value='" . $row['book_id'] . "'>" . $row['book_name'] . " (Available: " . $row['available_quantity'] . ")</option>";
                    }
                } else {
                    echo "<option value=''>No Books Available</option>";
                }
                ?>
            </select>

            <button type="submit">Issue Book</button>
        </form>

        <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>

</body>

</html>