<?php
// BLOCK 1: CONNECT to the database (never changes)
require 'connect.php';

// BLOCK 2: INSERT a new row when the form is submitted
// CHANGE: table name (exam_books) and column names (title, pages)
// One ? for each column
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO exam_books (title, pages) VALUES (?, ?)");
    $stmt->execute([$_POST['title'], $_POST['pages']]);

    // Redirect back to this page (never changes)
    header('Location: index.php');
    exit;
}

// BLOCK 3: READ all rows into an array
// CHANGE: table name (exam_books)
$stmt = $pdo->query("SELECT * FROM exam_books");
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- CHANGE: page title -->
    <title>Exam Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- BLOCK 4: HEADING. CHANGE: the text -->
    <h1>Exam Books</h1>

    <!-- BLOCK 5: FORM. CHANGE: label text, input type and name -->
    <!-- name must be the same as the column name -->
    <form method="post">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required>

        <label for="pages">Pages:</label>
        <input type="number" id="pages" name="pages" required>

        <button type="submit">Add</button>
    </form>

    <!-- BLOCK 6: CARDS. CHANGE: label text and column names -->
    <!-- One <p> line for each column in the table -->
    <div class="cards">
        <?php foreach ($rows as $row): ?>
            <div class="card">
                <p>Book ID: <?= htmlspecialchars($row['bookID']) ?></p>
                <p>Title: <?= htmlspecialchars($row['title']) ?></p>
                <p>Pages: <?= htmlspecialchars($row['pages']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>