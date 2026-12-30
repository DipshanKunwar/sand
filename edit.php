<?php
require 'connect.php';
$id = $_GET['id'];

if (isset($_POST['updateBook'])) {

    $bookName = $_POST['book_name'];
    $bookSubject = $_POST['book_subject'];
    $price = $_POST['price'];

    $sql = "UPDATE books
            JOIN book_prices ON books.book_id = book_prices.book_id
            SET books.book_name = :book_name,
                books.book_subject = :book_subject,
                book_prices.price = :price
            WHERE books.book_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':book_name' => $bookName,
        ':book_subject' => $bookSubject,
        ':price' => $price,
        ':id' => $id
    ]);
    header("Location: index.php");
    exit();
}
$sql = "SELECT * FROM books
        JOIN book_prices ON books.book_id = book_prices.book_id
        WHERE books.book_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$book = $stmt->fetch();
?>
<h2>Edit Book</h2>
<form method="POST">
    <label>Book Name:</label>
    <input type="text" name="book_name"
           value="<?= htmlspecialchars($book['book_name']) ?>" required>
    <label>Subject:</label>
    <input type="text" name="book_subject"
           value="<?= htmlspecialchars($book['book_subject']) ?>" required>
    <label>Price:</label>
    <input type="number" name="price" min="0.01" step="0.01"
           value="<?= htmlspecialchars($book['price']) ?>" required>
    <button type="submit" name="updateBook">Update Book</button>
</form>