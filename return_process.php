<?php
require 'config.php';
header('Content-Type: application/json');
$isbn = $_POST['isbn'] ?? '';
if (!$isbn) {
    echo json_encode(['success' => false, 'message' => 'ISBN不能为空']);
    exit;
}

// 查找未归还的记录（取最早的一条）
$stmt = $pdo->prepare("SELECT * FROM borrow_records WHERE isbn = ? AND return_time IS NULL ORDER BY borrow_time ASC LIMIT 1");
$stmt->execute([$isbn]);
$record = $stmt->fetch();

if (!$record) {
    echo json_encode(['success' => false, 'message' => '未找到未归还的借阅记录']);
    exit;
}

// 更新归还时间
$update = $pdo->prepare("UPDATE borrow_records SET return_time = NOW() WHERE id = ?");
if ($update->execute([$record['id']])) {
    $borrowTime = new DateTime($record['borrow_time']);
    $returnTime = new DateTime();
    $interval = $borrowTime->diff($returnTime);
    $exactDays = $interval->days + $interval->h/24 + $interval->i/1440;
    echo json_encode([
        'success' => true,
        'message' => '还书成功',
        'borrow_name' => $record['borrower_name'],
        'borrow_time' => $record['borrow_time'],
        'return_time' => date('Y-m-d H:i:s'),
        'total_days' => round($exactDays, 2) . ' 天'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => '还书处理失败']);
}
?>