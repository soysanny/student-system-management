<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $major  = trim($_POST['major'] ?? '');

    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO students (name, gender, major) VALUES (?, ?, ?)");
        $stmt->execute([$name, $gender, $major]);
        header("Location: index.php");
        exit;
    }
    $error = "Name is required.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Add Student</h1>

        <?php if (!empty($error)): ?>
            <p style="color:#dc2626;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Gender</label>
            <select name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <label>Major</label>
            <input type="text" name="major">

            <div class="actions">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-back" href="index.php">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
