<?php
require 'config.php';

$isbn = $_GET['isbn'] ?? '';
if (!$isbn) {
    die('无效的ISBN');
}

// 删除书籍（由于外键 ON DELETE CASCADE，相关借阅记录会自动删除）
$stmt = $pdo->prepare("DELETE FROM books WHERE isbn = ?");
if ($stmt->execute([$isbn])) {
    header('Location: index.php');
} else {
    echo '删除失败';
}