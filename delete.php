<?php
// BLOCK 1: CONNECT to the database (never changes)
require 'connect.php';

// BLOCK 2: DELETE the row with this id
// CHANGE: table name (exam_books) and ID column (bookID)
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM exam_books WHERE bookID = ?");
    $stmt->execute([$_GET['id']]);
}

// BLOCK 3: REDIRECT back to index.php (never changes)
header('Location: index.php');
exit;