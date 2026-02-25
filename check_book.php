<?php
require 'config.php';
header('Content-Type: application/json');
$isbn = $_GET['isbn'] ?? '';
if (!$isbn) {
    echo json_encode(['exists' => false, 'error' => '无ISBN']);
    exit;
}

// 获取一本书的信息（取最新一条）
$stmt = $pdo->prepare("SELECT * FROM books WHERE isbn = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$isbn]);
$book = $stmt->fetch();

if ($book) {
    // 统计总副本数和已借数量
    $stmt2 = $pdo->prepare("SELECT COUNT(*) as total FROM books WHERE isbn = ?");
    $stmt2->execute([$isbn]);
    $total = $stmt2->fetchColumn();

    $stmt3 = $pdo->prepare("SELECT COUNT(*) FROM borrow_records WHERE isbn = ? AND return_time IS NULL");
    $stmt3->execute([$isbn]);
    $borrowed = $stmt3->fetchColumn();

    echo json_encode([
        'exists' => true,
        'book' => $book,
        'total_copies' => (int)$total,
        'borrowed_copies' => (int)$borrowed
    ]);
} else {
    echo json_encode(['exists' => false]);
}
?>