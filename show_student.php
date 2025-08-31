<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

$students = $_SESSION['students'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Show Students</title>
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
                <li><a href="show_student.php" class="block px-4 py-2 rounded hover:bg-gray-700 bg-gray-700">Show Students</a></li>
                <li><a href="update_student.php" class="block px-4 py-2 rounded hover:bg-gray-700">Update Students</a></li>
                
                <li><a href="logout.php" class="block px-4 py-2 rounded hover:bg-red-600 text-red-300 hover:text-white">Logout</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10 overflow-auto">
        <h2 class="text-3xl font-semibold text-gray-800 mb-6">Students List</h2>

        <?php if (empty($students)): ?>
            <p>No students found.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white shadow rounded">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="py-3 px-6 text-left">Name</th>
                            <th class="py-3 px-6 text-left">Class</th>
                            <th class="py-3 px-6 text-left">Roll No</th>
                            <th class="py-3 px-6 text-left">Email</th>
                            <th class="py-3 px-6 text-left">Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 px-6"><?= htmlspecialchars($student['name']) ?></td>
                                <td class="py-2 px-6"><?= htmlspecialchars($student['class']) ?></td>
                                <td class="py-2 px-6"><?= htmlspecialchars($student['roll_no']) ?></td>
                                <td class="py-2 px-6"><?= htmlspecialchars($student['email']) ?></td>
                                <td class="py-2 px-6"><?= htmlspecialchars($student['phone']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>
