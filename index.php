<?php
// BLOCK 1: CONNECT to the database (never changes)
require 'connect.php';

// BLOCK 2: READ all rows into an array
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
    <!-- BLOCK 3: HEADING. CHANGE: the text -->
    <h1>Exam Books</h1>

    <!-- BLOCK 4: FORM, sends the data to add.php -->
    <!-- CHANGE: label text, input type and name (same as the column name) -->
    <form action="add.php" method="post">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required>

        <label for="pages">Pages:</label>
        <input type="number" id="pages" name="pages" required>

        <button type="submit">Add</button>
    </form>

    <!-- BLOCK 5: CARDS. CHANGE: label text and column names -->
    <div class="cards">
        <?php foreach ($rows as $row): ?>
            <div class="card">
                <p>Book ID: <?= htmlspecialchars($row['bookID']) ?></p>
                <p>Title: <?= htmlspecialchars($row['title']) ?></p>
                <p>Pages: <?= htmlspecialchars($row['pages']) ?></p>

                <!-- LINKS. CHANGE: ID column name (bookID) -->
                <a href="edit.php?id=<?= htmlspecialchars($row['bookID']) ?>">Edit</a>
                <a href="delete.php?id=<?= htmlspecialchars($row['bookID']) ?>">Delete</a>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>