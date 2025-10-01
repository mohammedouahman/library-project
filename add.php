<?php
include 'db.php';

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];

    $conn->query("INSERT INTO books (title, author, year, genre) VALUES ('$title', '$author', '$year', '$genre')");
    header('Location: index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Book</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Add New Book</h1>
    <form method="POST">
        <input type="text" name="title" placeholder="Title" required><br><br>
        <input type="text" name="author" placeholder="Author" required><br><br>
        <input type="number" name="year" placeholder="Year" required><br><br>
        <input type="text" name="genre" placeholder="Genre"><br><br>
        <button type="submit" name="submit" class="add-btn">Add Book</button>
    </form>
</div>
</body>
</html>
