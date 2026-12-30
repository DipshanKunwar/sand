<?php
require 'connect.php';

if (isset($_POST['deleteBook'])) {
    $id = [':id' => $_POST['book_id']];

    $pdo->prepare("DELETE FROM book_prices WHERE book_id = :id")->execute($id);
    $pdo->prepare("DELETE FROM books WHERE book_id = :id")->execute($id);
}

header("Location: index.php");
exit();