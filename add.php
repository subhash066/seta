<?php
// BLOCK 1: CONNECT to the database (never changes)
require 'connect.php';

// BLOCK 2: INSERT the new row when the form is submitted
// CHANGE: table name (exam_books) and column names (title, pages)
// One ? for each column
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO exam_books (title, pages) VALUES (?, ?)");
    $stmt->execute([$_POST['title'], $_POST['pages']]);
}

// BLOCK 3: REDIRECT back to index.php (never changes)
header('Location: index.php');
exit;