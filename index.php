<?php
include 'db_connect.php';

// --- 1. FETCH STATS ---
$books_count = 0;
$sql_books = "SELECT SUM(available_quantity) as total FROM books";
$result_books = $conn->query($sql_books);
if ($result_books && $result_books->num_rows > 0) {
    $row = $result_books->fetch_assoc();
    $books_count = $row['total'] ? $row['total'] : 0;
}

$students_count = 0;
$sql_students = "SELECT COUNT(*) as total FROM students";
$result_students = $conn->query($sql_students);
if ($result_students && $result_students->num_rows > 0) {
    $students_count = $result_students->fetch_assoc()['total'];
}

// --- 2. FETCH NEW ARRIVALS (Latest 3 Books) ---
$new_arrivals = [];
$sql_new = "SELECT book_name, author FROM books ORDER BY book_id DESC LIMIT 3";
$result_new = $conn->query($sql_new);
if ($result_new && $result_new->num_rows > 0) {
    while ($row = $result_new->fetch_assoc()) {
        $new_arrivals[] = $row;
    }
}

// --- 3. HANDLE SEARCH LOGIC ---
$search_message = "";
$msg_color = "";
$search_value = "";

if (isset($_GET['q'])) {
    $search_value = $_GET['q'];
    $q = $conn->real_escape_string($search_value);
    $sql_search = "SELECT * FROM books WHERE (book_name LIKE '%$q%' OR author LIKE '%$q%') AND available_quantity > 0";
    $result_search = $conn->query($sql_search);

    if ($result_search->num_rows > 0) {
        $search_message = "Book is Available!";
        $msg_color = "bg-green-100 text-green-700 border-green-400";
    } else {
        $search_message = "Not Available";
        $msg_color = "bg-red-100 text-red-700 border-red-400";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library | Modern Library Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-image: url("assets/home.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }

        .fade-out {
            opacity: 0;
            transition: opacity 1s ease-out;
        }
    </style>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">

    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-book-reader text-blue-600 text-3xl"></i>
                    <span class="text-2xl font-bold text-gray-800 tracking-tight">Library</span>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <a href="admin/admin_login.php"
                        class="flex items-center px-5 py-2.5 rounded-lg text-blue-600 font-semibold border-2 border-blue-600 hover:bg-blue-50 transition-all duration-300"><i
                            class="fas fa-user-shield mr-2"></i> Admin Login</a>
                    <a href="Student/student_login.php"
                        class="flex items-center px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all duration-300"><i
                            class="fas fa-graduation-cap mr-2"></i> Student Login</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        <section class="hero-gradient text-white py-20 px-4">
            <div class="max-w-7xl mx-auto text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight">Manage Your Library <br><span
                        class="text-blue-200">The Smart Way</span></h1>
                <p class="text-lg md:text-xl text-blue-100 mb-10 max-w-2xl mx-auto">A comprehensive digital platform for
                    students to track issued books and for administrators to manage inventory.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <div class="bg-white/10 backdrop-blur-md p-6 rounded-xl border border-white/20 min-w-[200px]">
                        <h3 class="text-3xl font-bold mb-2"><?php echo $books_count; ?></h3>
                        <p class="text-blue-100">Books Available</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md p-6 rounded-xl border border-white/20 min-w-[200px]">
                        <h3 class="text-3xl font-bold mb-2"><?php echo $students_count; ?></h3>
                        <p class="text-blue-100">Active Students</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">

                <div
                    class="p-8 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-shadow duration-300 text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-blue-600 text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Easy Search</h4>
                    <p class="text-gray-600 mb-4">Find books by title or author instantly.</p>
                    <form action="index.php" method="GET" class="mt-4">
                        <input type="text" name="q" value="<?php echo htmlspecialchars($search_value); ?>" required
                            placeholder="Type book or author..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none mb-3">
                        <button type="submit"
                            class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition-all">Search
                            Library</button>
                    </form>
                    <?php if ($search_message != ""): ?>
                        <div id="searchMsg"
                            class="mt-4 p-3 rounded-lg border <?php echo $msg_color; ?> font-bold shadow-sm">
                            <?php echo $search_message; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div
                    class="p-8 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-shadow duration-300 text-left">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-book-open text-green-600 text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-3 text-center">New Arrivals</h4>
                    <p class="text-gray-600 mb-4 text-center text-sm">Recently added to our collection:</p>

                    <ul class="space-y-3">
                        <?php if (!empty($new_arrivals)): ?>
                            <?php foreach ($new_arrivals as $book): ?>
                                <li class="flex items-center text-sm text-gray-700 border-b pb-2">
                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                    <div>
                                        <span class="font-bold block"><?php echo $book['book_name']; ?></span>
                                        <span class="text-xs text-gray-500">by <?php echo $book['author']; ?></span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="text-center text-gray-500">No books added recently.</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div
                    class="p-8 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-shadow duration-300 text-left">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-list-ul text-purple-600 text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-3 text-center">Library Rules</h4>
                    <p class="text-gray-600 mb-4 text-center text-sm">Please follow these guidelines:</p>

                    <ul class="space-y-3 text-sm text-gray-700">
                        <li class="flex items-start">
                            <i class="fas fa-info-circle text-purple-500 mr-2 mt-1"></i>
                            <span>Students can borrow max <strong>3 books</strong> at a time.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-clock text-purple-500 mr-2 mt-1"></i>
                            <span>Books must be returned within <strong>15 days</strong>.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-purple-500 mr-2 mt-1"></i>
                            <span>Late return fine is <strong>$1 per day</strong>.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-ban text-purple-500 mr-2 mt-1"></i>
                            <span>Damaged books must be replaced.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </section>
    </main>

    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-3 gap-8 border-b border-gray-800 pb-10">
            <div>
                <div class="flex items-center space-x-2 mb-6">
                    <i class="fas fa-book-reader text-blue-500 text-2xl"></i>
                    <span class="text-xl font-bold text-white">Library</span>
                </div>
                <p class="text-sm leading-relaxed">The silence of the library is where your loudest victories are being
                    prepared. Don't stop now; you are writing your own history, one study session at a time.
                </p>
            </div>
            <div>
                <h5 class="text-white font-bold mb-6 uppercase text-sm tracking-widest">Connect With Us</h5>
                <div class="flex space-x-4">
                    <a href="https://www.linkedin.com/in/vikas-kumar-03846834b/"
                        class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 transition-all"><i
                            class="fab fa-linkedin"></i></a>
                    <a href="https://github.com/cimage445"
                        class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-400 transition-all"><i
                            class="fab fa-github"></i></a>
                </div>
                kvikas2302@gmail.com
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-8 flex flex-col md:flex-row justify-between items-center text-xs">
            <p>&copy; 2026 Library Management System. All rights reserved.</p>
        </div>
    </footer>

    <script>
        if (window.history.replaceState) { window.history.replaceState(null, null, window.location.pathname); }
        const msg = document.getElementById('searchMsg');
        if (msg) { setTimeout(() => { msg.classList.add('fade-out'); setTimeout(() => { msg.style.display = 'none'; }, 1000); }, 4000); }
    </script>
</body>

</html>
