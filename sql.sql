USE read;

-- 书籍表
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,           -- 主键ID
    isbn VARCHAR(20) UNIQUE NOT NULL,            -- ISBN，唯一且不能为空
    bookName VARCHAR(255) NOT NULL,               -- 书名
    author VARCHAR(255),                          -- 作者
    press VARCHAR(255),                            -- 出版社
    pressDate VARCHAR(50),                         -- 出版日期
    picture VARCHAR(500),                          -- 封面图片URL
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- 录入时间
) ENGINE=InnoDB;

-- 借阅记录表
CREATE TABLE borrow_records (
    id INT AUTO_INCREMENT PRIMARY KEY,           -- 主键ID
    isbn VARCHAR(20) NOT NULL,                    -- 借阅书籍的ISBN
    borrower_name VARCHAR(100) NOT NULL,          -- 借阅人姓名
    borrower_phone VARCHAR(20) NOT NULL,          -- 借阅人手机号
    borrow_days INT NOT NULL,                      -- 计划借阅天数
    borrow_time DATETIME NOT NULL,                 -- 借出时间
    return_time DATETIME DEFAULT NULL,             -- 归还时间（NULL表示未归还）
    FOREIGN KEY (isbn) REFERENCES books(isbn) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;