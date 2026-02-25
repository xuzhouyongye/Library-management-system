<?php
// ==================== 配置文件 config.php ====================
// 数据库配置（请根据实际环境修改）
$db_config = [
    'host' => 'localhost',
    'dbname' => '',
    'username' => '',
    'password' => '',
    'charset' => 'utf8mb4'
];

try {
    $dsn = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
    $pdo = new PDO($dsn, $db_config['username'], $db_config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die('数据库连接失败: ' . $e->getMessage());
}

// ==================== 数据库表结构 SQL ====================
/*
CREATE DATABASE IF NOT EXISTS library DEFAULT CHARSET utf8mb4;
USE library;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE NOT NULL,
    bookName VARCHAR(255) NOT NULL,
    author VARCHAR(255),
    press VARCHAR(255),
    pressDate VARCHAR(50),
    picture VARCHAR(500),  -- 存储封面图片URL
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE borrow_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL,
    borrower_name VARCHAR(100) NOT NULL,
    borrower_phone VARCHAR(20) NOT NULL,
    borrow_days INT NOT NULL,  -- 计划借阅天数
    borrow_time DATETIME NOT NULL,
    return_time DATETIME DEFAULT NULL,
    FOREIGN KEY (isbn) REFERENCES books(isbn) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
*/
?>