<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

// Initialize students array if not set
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

// Handle delete request
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    if (isset($_SESSION['students'][$deleteId])) {
        unset($_SESSION['students'][$deleteId]);
        // Reindex array keys to keep them consistent
        $_SESSION['students'] = array_values($_SESSION['students']);
    }
    header('Location: update_student.php');
    exit();
}

$error = '';
$success = '';

// Get student ID from query param (for editing)
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Validate student ID
if ($id !== null && !isset($_SESSION['students'][$id])) {
    $error = "Invalid student ID.";
    $id = null;
}

// Handle update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id !== null && isset($_SESSION['students'][$id])) {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $class = filter_input(INPUT_POST, 'class', FILTER_SANITIZE_STRING);
    $roll_no = filter_input(INPUT_POST, 'roll_no', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);

    if ($name && $class && $roll_no && $email && $phone) {
        $_SESSION['students'][$id] = [
            'name' => $name,
            'class' => $class,
            'roll_no' => $roll_no,
            'email' => $email,
            'phone' => $phone,
        ];
        $success = "Student updated successfully.";
    } else {
        $error = "Please fill all fields correctly.";
    }
}

// If editing, load the student data to prefill the form
if ($id !== null && isset($_SESSION['students'][$id])) {
    $student = $_SESSION['students'][$id];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Update Students</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function confirmDelete(name, id) {
            if (confirm(`Are you sure you want to delete student "${name}"?`)) {
                window.location.href = `update_student.php?delete=${id}`;
            }
        }
    </script>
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
<main style="flex-grow: 1;" class="p-10 overflow-auto max-w-full">


        <h1 class="text-3xl font-semibold mb-6 text-gray-800">Update Students</h1>

        <?php if ($error): ?>
            <p class="text-red-600 mb-4"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="text-green-600 mb-4"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <!-- Show update form only if editing a student -->
        <?php if (isset($student)): ?>
            <form method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-10 max-w-xl">
                <h2 class="text-xl font-semibold mb-4">Edit Student: <?= htmlspecialchars($student['name']) ?></h2>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required
                           class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Class</label>
                    <input type="text" name="class" value="<?= htmlspecialchars($student['class']) ?>" required
                           class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Roll No</label>
                    <input type="text" name="roll_no" value="<?= htmlspecialchars($student['roll_no']) ?>" required
                           class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required
                           class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" />
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Phone No</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>" required
                           class="w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring focus:border-blue-300" />
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                        Update Student
                    </button>
                    <a href="update_student.php" class="text-blue-600 hover:underline">Cancel</a>
                </div>
            </form>
        <?php endif; ?>

        <!-- Students Table -->
        <div class="overflow-x-auto bg-white shadow rounded">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Roll No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($_SESSION['students'])): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">No students available.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($_SESSION['students'] as $key => $stud): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($stud['name']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($stud['class']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($stud['roll_no']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($stud['email']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($stud['phone']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-center space-x-4">
                                    <a href="update_student.php?id=<?= $key ?>" 
                                       class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                        Edit
                                    </a>
                                    <button
                                        onclick="confirmDelete('<?= htmlspecialchars(addslashes($stud['name'])) ?>', <?= $key ?>)"
                                        class="text-red-600 hover:text-red-900 font-semibold">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
