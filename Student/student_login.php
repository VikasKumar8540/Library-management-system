<?php
session_start();
include '../db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sid = $_POST['student_id'];
    $password = $_POST['password'];

    // check student credentials
    $sql = "SELECT * FROM students WHERE student_id = '$sid' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Login Successful
        $_SESSION['student_login_user'] = $row['student_id']; // Session Name different from Admin to avoid conflict
        $_SESSION['student_name'] = $row['name'];

        // Redirect to Student Dashboard
        header("Location: student_dashboard.php");
        exit();
    } else {
        $message = "Invalid Student ID or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            padding-top: 50px;
            background-color: #e9ecef;
        }

        .login-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px 0px #aaa;
            width: 300px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #17a2b8;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #138496;
        }

        .error {
            color: red;
            text-align: center;
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2 style="text-align: center; color: #17a2b8;">Student Login</h2>

        <?php if ($message != "") {
            echo "<p class='error'>$message</p>";
        } ?>

        <form method="POST" action="">
            <label>Student ID:</label>
            <input type="text" name="student_id" required placeholder="e.g. S101">

            <label>Password:</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <a href="../admin/admin_login.php" class="link">Admin Login? Click Here</a>
    </div>

</body>

</html>