<?php
session_start();
include '../db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// HANDLE RETURN ACTION
if (isset($_GET['action']) && $_GET['action'] == 'return') {
    $issue_id = $_GET['id'];
    $book_id = $_GET['book_id'];
    $return_date = date('Y-m-d');

    $check_sql = "SELECT status FROM issued_books WHERE issue_id = '$issue_id'";
    $check_result = $conn->query($check_sql);
    $status_row = $check_result->fetch_assoc();

    if ($status_row['status'] == 'Issued') {

        // Update Issue Record to 'Returned'
        $sql_update_issue = "UPDATE issued_books 
                             SET status = 'Returned', return_date = '$return_date' 
                             WHERE issue_id = '$issue_id'";

        if ($conn->query($sql_update_issue) === TRUE) {

            $sql_update_book = "UPDATE books 
                                SET available_quantity = available_quantity + 1 
                                WHERE book_id = '$book_id' 
                                AND available_quantity < quantity";

            $conn->query($sql_update_book);

            $message = "Book Returned Successfully! Stock Updated.";
        } else {
            $message = "Error updating record: " . $conn->error;
        }

    } else {
        $message = "Notice: This book has already been returned.";
    }
}

// FETCH CURRENTLY ISSUED BOOKS
$sql = "SELECT i.issue_id, i.issue_date, i.book_id, s.name AS student_name, s.student_id, b.book_name 
        FROM issued_books i
        JOIN students s ON i.student_id = s.student_id
        JOIN books b ON i.book_id = b.book_id
        WHERE i.status = 'Issued'
        ORDER BY i.issue_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Return Books</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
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
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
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

        .btn-return {
            background-color: #dc3545;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn-return:hover {
            background-color: #c82333;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #555;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Manage Returns (Currently Issued Books)</h2>

        <?php if ($message != ""): ?>
            <div
                class="msg <?php echo (strpos($message, 'Error') !== false || strpos($message, 'Notice') !== false) ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Issue ID</th>
                    <th>Student Name (ID)</th>
                    <th>Book Name</th>
                    <th>Issue Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['issue_id'] . "</td>";
                        echo "<td>" . $row['student_name'] . " (" . $row['student_id'] . ")</td>";
                        echo "<td>" . $row['book_name'] . "</td>";
                        echo "<td>" . $row['issue_date'] . "</td>";
                        echo "<td><a href='return_book.php?action=return&id=" . $row['issue_id'] . "&book_id=" . $row['book_id'] . "' class='btn-return'>Return Book</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No books are currently issued.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>

</body>

</html>