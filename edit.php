<?php
// BLOCK 1: CONNECT to the database (never changes)
require 'connect.php';

// BLOCK 2: UPDATE the row when the form is submitted
// CHANGE: table name (exam_books), column names (title, pages) and ID column (bookID)
// The id must be last, because WHERE has the last ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE exam_books SET title = ?, pages = ? WHERE bookID = ?");
    $stmt->execute([$_POST['title'], $_POST['pages'], $_POST['id']]);

    header('Location: index.php');
    exit;
}

// BLOCK 3: READ the one row to edit
// CHANGE: table name (exam_books) and ID column (bookID)
$stmt = $pdo->prepare("SELECT * FROM exam_books WHERE bookID = ?");
$stmt->execute([$_GET['id'] ?? 0]);
$row = $stmt->fetch();

// If there is no such row, go back (never changes)
if (!$row) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Book</h1>

    <!-- BLOCK 4: FORM filled with the old values -->
    <!-- CHANGE: label text, input type, name and column names -->
    <form method="post">
        <!-- Hidden input: tells PHP which row to update. CHANGE: bookID -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($row['bookID']) ?>">

        <label for="title">Title:</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>

        <label for="pages">Pages:</label>
        <input type="number" id="pages" name="pages" value="<?= htmlspecialchars($row['pages']) ?>" required>

        <button type="submit">Save</button>
    </form>
</body>
</html>