<?php
require 'connect.php';

// ADD BOOK
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO books (book_name, book_subject, price)
                           VALUES (:book_name, :book_subject, :price)");
    $stmt->execute([
        ':book_name' => $_POST['book_name'],
        ':book_subject' => $_POST['book_subject'],
        ':price' => $_POST['price']
    ]);

    header("Location: index.php");
    exit();
}

// DISPLAY BOOKS
$books = $pdo->query("SELECT * FROM books ORDER BY book_id")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Price App</title>
</head>
<body>
    <h1>Book Price App</h1>

    <form method="POST">
        <label>Book name</label>
        <input type="text" name="book_name" maxlength="150" required>
        <label>Subject</label>
        <input type="text" name="book_subject" maxlength="100" required>
        <label>Price</label>
        <input type="number" name="price" min="0.01" step="0.01" required>
        <button type="submit" name="add">Add Book</button>
    </form>
    <br>

    <table border="1">
        <tr>
            <th>Book ID</th>
            <th>Book Name</th>
            <th>Subject</th>
            <th>Price</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        <?php foreach ($books as $book) { ?>
        <tr>
            <td><?= htmlspecialchars($book['book_id']) ?></td>
            <td><?= htmlspecialchars($book['book_name']) ?></td>
            <td><?= htmlspecialchars($book['book_subject']) ?></td>
            <td><?= htmlspecialchars($book['price'] ?? '') ?></td>
            <td><a href="edit.php?id=<?= $book['book_id'] ?>">Edit</a></td>
            <td>
                <form method="POST" action="delete.php">
                    <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                    <button type="submit" name="deleteBook">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>