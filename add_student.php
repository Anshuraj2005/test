<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['students'])) {
        $_SESSION['students'] = [];
    }

    $newStudent = [
        'name' => trim($_POST['name']),
        'class' => trim($_POST['class']),
        'roll_no' => trim($_POST['roll_no']),
        'email' => trim($_POST['email']),
        'phone' => trim($_POST['phone']),
    ];

    $_SESSION['students'][] = $newStudent;

    // Redirect to show_student.php to see the added students
    header('Location: show_student.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white flex flex-col p-6 space-y-6">
        <h2 class="text-2xl font-bold text-center border-b border-gray-700 pb-4">Admin Panel</h2>
        <nav class="flex-1">
            <ul class="space-y-3">
                <li><a href="dashboard.php" class="block px-4 py-2 rounded hover:bg-gray-700">Dashboard</a></li>
                <li><a href="add_student.php" class="block px-4 py-2 rounded hover:bg-gray-700 bg-gray-700">Add Student</a></li>
                <li><a href="show_student.php" class="block px-4 py-2 rounded hover:bg-gray-700">Show Students</a></li>
                <li><a href="update_student.php" class="block px-4 py-2 rounded hover:bg-gray-700">Update Students</a></li>
              
                <li><a href="logout.php" class="block px-4 py-2 rounded hover:bg-red-600 text-red-300 hover:text-white">Logout</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">
        <h2 class="text-3xl font-semibold text-gray-800 mb-6">Add Student</h2>

        <form action="add_student.php" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 max-w-xl">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text" name="name" class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Class</label>
                <input type="text" name="class" class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Roll No</label>
                <input type="text" name="roll_no" class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Phone No</label>
                <input type="text" name="phone" class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" required>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                    Save Student
                </button>
            </div>
        </form>
    </main>

</body>
</html>
