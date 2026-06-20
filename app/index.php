<?php
require 'db.php';

$students = $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h1>Student Management System</h1>
            <a class="btn btn-primary" href="add.php">+ Add Student</a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Major</th>
                <th>Actions</th>
            </tr>
            <?php if (count($students) === 0): ?>
                <tr><td colspan="5">No students yet. Click "Add Student" to create one.</td></tr>
            <?php endif; ?>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['id']) ?></td>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= htmlspecialchars($s['gender']) ?></td>
                    <td><?= htmlspecialchars($s['major']) ?></td>
                    <td>
                        <a class="btn btn-edit" href="edit.php?id=<?= $s['id'] ?>">Edit</a>
                        <a class="btn btn-delete" href="delete.php?id=<?= $s['id'] ?>"
                           onclick="return confirm('Delete this student?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
