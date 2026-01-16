<?php
include '../db_connect.php';

// Fetch available book
$sql = "SELECT * FROM books WHERE available_quantity > 0 ORDER BY book_name ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Books | LibStream</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 p-6">

    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Available Books (On Shelf)</h1>
            <a href="index.php" class="text-blue-600 hover:text-blue-800 font-semibold transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Back to Home
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-gray-700 font-bold uppercase text-sm">Book Name</th>
                        <th class="px-6 py-4 text-gray-700 font-bold uppercase text-sm">Author</th>
                        <th class="px-6 py-4 text-gray-700 font-bold uppercase text-sm text-center">Copies Available</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr class='hover:bg-blue-50 transition-colors'>";
                            echo "<td class='px-6 py-4 font-semibold text-gray-800'>" . $row['book_name'] . "</td>";
                            echo "<td class='px-6 py-4 text-gray-600'>" . $row['author'] . "</td>";
                            
                            // Highlight the available quantity
                            echo "<td class='px-6 py-4 text-center'>";
                            echo "<span class='inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold'>" . $row['available_quantity'] . " Available</span>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' class='px-6 py-8 text-center text-gray-500'>Sorry, all books are currently issued to students.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>