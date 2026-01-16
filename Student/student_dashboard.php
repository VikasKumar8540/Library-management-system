<?php
session_start();
include '../db_connect.php';

// Check if Student is logged in
if (!isset($_SESSION['student_login_user'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_login_user'];
$student_name = $_SESSION['student_name'];

// FETCH HISTORY: Get all books issued to THIS student
$sql = "SELECT b.book_name, b.author, i.issue_date, i.return_date, i.status 
        FROM issued_books i
        JOIN books b ON i.book_id = b.book_id
        WHERE i.student_id = '$student_id'
        ORDER BY i.issue_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Library Dashboard</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #17a2b8;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        h2 {
            margin: 0;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #17a2b8;
            color: white;
        }

        .status-issued {
            color: #dc3545;
            font-weight: bold;
        }

        .status-returned {
            color: #28a745;
            font-weight: bold;
        }

        .logout-btn {
            background-color: #333;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <div>
                <h2>My Books</h2>
                <span>Welcome, <?php echo $student_name; ?> (<?php echo $student_id; ?>)</span>
            </div>
            <a href="student_logout.php" class="logout-btn">Logout</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Issue Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['book_name'] . "</td>";
                        echo "<td>" . $row['author'] . "</td>";
                        echo "<td>" . $row['issue_date'] . "</td>";

                        // Show Return Date or "Not yet returned"
                        if ($row['return_date'] == NULL) {
                            echo "<td>--</td>";
                        } else {
                            echo "<td>" . $row['return_date'] . "</td>";
                        }

                        $status_class = ($row['status'] == 'Issued') ? 'status-issued' : 'status-returned';
                        echo "<td class='$status_class'>" . $row['status'] . "</td>";

                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>You haven't borrowed any books yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>

</html>