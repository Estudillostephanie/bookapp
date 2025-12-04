<?php
require "inc/db.php";
require "inc/functions.php";

if (!isset($_SESSION['user_id'])) redirect("login.php");

if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO books (title, author, year) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['title'], $_POST['author'], $_POST['year']]);
    $_SESSION['success'] = "Book added successfully!";
    redirect("index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 500px;">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-3">Add Book</h3>
        <form method="POST">
            <label>Title</label>
            <input class="form-control mb-2" type="text" name="title" required>
            <label>Author</label>
            <input class="form-control mb-2" type="text" name="author" required>
            <label>Year</label>
            <input class="form-control mb-3" type="number" name="year" required>
            <button class="btn btn-primary w-100">Add</button>
        </form>
        <a href="index.php" class="btn btn-secondary w-100 mt-3">Back</a>
    </div>
</div>
</body>
</html>
