<?php
session_start();
include '../db_connect.php';

// Ensure only logged-in admin can access
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sid = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Ensure Student ID or Email doesn't already exist
    $check_sql = "SELECT * FROM students WHERE student_id = '$sid' OR email = '$email'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $message = "Error: Student ID or Email already exists!";
    } else {
        // Insert new student
        $sql = "INSERT INTO students (student_id, name, email, password) 
                VALUES ('$sid', '$name', '$email', '$pass')";

        if ($conn->query($sql) === TRUE) {
            $message = "Student registered successfully!";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #807c7cff;
            padding: 20px;
        }

         body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("../assets/students.jpg");
            background-size: cover;
            opacity: 0.4;
            z-index: -1;
            position: fixed;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            background: #e3bdbdff;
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
        input[type="email"],
        input[type="password"] {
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
            background-color: #28a745;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background-color: #218838;
        }

        /* Message Box Styles */
        .msg-box {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            display: none;
        }

        /* Hidden by default */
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

        /* Fade out animation */
        .fade-out {
            opacity: 0;
            transition: opacity 1s ease-out;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Add New Student</h2>

        <?php if ($message != ""): ?>
            <div id="alertBox" class="msg-box <?php echo (strpos($message, 'Error') !== false) ? 'error' : 'success'; ?>"
                style="display: block;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Student ID (Unique):</label>
            <input type="text" name="student_id" required placeholder="e.g. S101">

            <label>Full Name:</label>
            <input type="text" name="name" required placeholder="e.g. Rahul Kumar">

            <label>Email:</label>
            <input type="email" name="email" required placeholder="e.g. rahul@example.com">

            <label>Password (For Student Login):</label>
            <input type="password" name="password" required>

            <button type="submit">Register Student</button>
        </form>

        <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>

    <script>
        // 1. Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        // 2. Auto-hide message after 3 seconds
        const alertBox = document.getElementById('alertBox');
        if (alertBox) {
            setTimeout(() => {
                alertBox.classList.add('fade-out');
                setTimeout(() => { alertBox.style.display = 'none'; }, 1000);
            }, 3000);
        }
    </script>

</body>

</html>