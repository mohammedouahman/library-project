<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM books WHERE id=$id");
$book = $result->fetch_assoc();

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];

    $conn->query("UPDATE books SET title='$title', author='$author', year='$year', genre='$genre' WHERE id=$id");
    header('Location: index.php');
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
<div class="container">
    <h1>Edit Book</h1>
    <form method="POST">
        <input type="text" name="title" value="<?= $book['title'] ?>" required><br><br>
        <input type="text" name="author" value="<?= $book['author'] ?>" required><br><br>
        <input type="number" name="year" value="<?= $book['year'] ?>" required><br><br>
        <input type="text" name="genre" value="<?= $book['genre'] ?>"><br><br>
        <button type="submit" name="submit" class="edit-btn">Update Book</button>
    </form>
</div>
</body>
</html>
