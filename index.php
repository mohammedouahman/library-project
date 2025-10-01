<?php
include 'db.php';

$result = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Database</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Library Books</h1>
    <a href="add.php"><button class="add-btn">Add New Book</button></a>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>Genre</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['author'] ?></td>
            <td><?= $row['year'] ?></td>
            <td><?= $row['genre'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>"><button class="edit-btn">Edit</button></a>
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">
                    <button class="delete-btn">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
