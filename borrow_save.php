<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = $_POST['isbn'] ?? '';
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $days = intval($_POST['days'] ?? 0);

    if (!$isbn || !$name || !$phone || $days <= 0) {
        die('请完整填写信息');
    }

    // 检查该ISBN的总副本数和已借数量
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM books WHERE isbn = ?");
    $stmt->execute([$isbn]);
    $total = $stmt->fetchColumn();

    if ($total == 0) {
        die('书籍不存在，无法借阅');
    }

    $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM borrow_records WHERE isbn = ? AND return_time IS NULL");
    $stmt2->execute([$isbn]);
    $borrowed = $stmt2->fetchColumn();

    if ($borrowed >= $total) {
        die('本书所有副本均已借出，暂时无法借阅');
    }

    $sql = "INSERT INTO borrow_records (isbn, borrower_name, borrower_phone, borrow_days, borrow_time) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$isbn, $name, $phone, $days])) {
        header('Location: borrow.php?success=1');
    } else {
        echo '借书失败';
    }
}
?>