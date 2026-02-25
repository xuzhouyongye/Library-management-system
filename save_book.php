<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = $_POST['isbn'] ?? '';
    $bookName = $_POST['bookName'] ?? '';
    $author = $_POST['author'] ?? '';
    $press = $_POST['press'] ?? '';
    $pressDate = $_POST['pressDate'] ?? '';
    $picture = $_POST['picture'] ?? '';

    if (!$isbn || !$bookName) {
        die('ISBN和书名不能为空');
    }

    // 不再检查是否已存在，直接插入（允许重复ISBN）
    $sql = "INSERT INTO books (isbn, bookName, author, press, pressDate, picture) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$isbn, $bookName, $author, $press, $pressDate, $picture])) {
        header('Location: add_book.php?success=1');
    } else {
        echo '保存失败';
    }
}
?>