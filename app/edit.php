<?php
require 'db.php';

$id = $_GET['id'] ?? $_POST['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $major  = trim($_POST['major'] ?? '');

    if ($name !== '') {
        $stmt = $pdo->prepare("UPDATE students SET name = ?, gender = ?, major = ? WHERE id = ?");
        $stmt->execute([$name, $gender, $major, $id]);
        header("Location: index.php");
        exit;
    }
    $error = "Name is required.";
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Student</h1>

        <?php if (!empty($error)): ?>
            <p style="color:#dc2626;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($student['id']) ?>">

            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>

            <label>Gender</label>
            <select name="gender">
                <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                    <option value="<?= $g ?>" <?= $student['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>

            <label>Major</label>
            <input type="text" name="major" value="<?= htmlspecialchars($student['major']) ?>">

            <div class="actions">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn btn-back" href="index.php">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
