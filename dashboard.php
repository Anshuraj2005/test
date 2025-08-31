<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white flex flex-col p-6 space-y-6">
        <h2 class="text-2xl font-bold text-center border-b border-gray-700 pb-4">Admin Panel</h2>
        <nav class="flex-1">
            <ul class="space-y-3">
                   <li><a href="dashboard.php" class="block px-4 py-2 rounded hover:bg-gray-700">Dashboard</a></li>
                <li><a href="add_student.php" class="block px-4 py-2 rounded hover:bg-gray-700">Add Student</a></li>
                <li><a href="show_student.php" class="block px-4 py-2 rounded hover:bg-gray-700">Show Students</a></li>
                <li><a href="update_student.php" class="block px-4 py-2 rounded hover:bg-gray-700">Update Students</a></li>
                
                <li><a href="logout.php" class="block px-4 py-2 rounded hover:bg-red-600 text-red-300 hover:text-white">Logout</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">
        <h1 class="text-4xl font-semibold text-gray-800 mb-4">Welcome, Admin</h1>
        <p class="text-gray-600 text-lg">Select an option from the sidebar to manage students.</p>
    </main>

</body>
</html>
