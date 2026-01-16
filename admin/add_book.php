<?php
session_start();
include '../db_connect.php';

// specific check to ensure only logged-in admins can access
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['book_name'];
    $author = $_POST['author'];
    $qty = $_POST['quantity'];

    // When adding a new book, Available Copies = Total Copies
    $available = $qty;

    // SQL Insert
    $sql = "INSERT INTO books (book_name, author, quantity, available_quantity) 
            VALUES ('$title', '$author', '$qty', '$available')";

    if ($conn->query($sql) === TRUE) {
        $message = "Book added successfully! <a href='admin_dashboard.php'>Go to Dashboard</a>";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add New Book</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #867a7aff;
            padding: 20px;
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

        .container {
            max-width: 500px;
            margin: 0 auto;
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

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #b3a8a8;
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
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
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
        <h2>Add New Book</h2>

        <?php if ($message != "") {
            echo "<div class='msg'>$message</div>";
        } ?>

        <form method="POST" action="">
            <label>Book Name:</label>
            <input type="text" name="book_name" required placeholder="e.g. Intro to C Programming">

            <label>Author Name:</label>
            <input type="text" name="author" required placeholder="e.g. Dennis Ritchie">

            <label>Total Copies:</label>
            <input type="number" name="quantity" required min="1" value="1">

            <button type="submit">Add Book</button>
        </form>

        <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>

</body>

</html>