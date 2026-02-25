<?php
require 'config.php';

// 获取搜索关键词（默认空字符串）
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// 构建查询：使用子查询统计已借出数量，避免LEFT JOIN可能带来的问题
$sql = "SELECT 
            b.isbn,
            MAX(b.bookName) as bookName,
            MAX(b.author) as author,
            MAX(b.press) as press,
            MAX(b.pressDate) as pressDate,
            COUNT(*) as total_copies,
            (SELECT COUNT(*) FROM borrow_records WHERE isbn = b.isbn AND return_time IS NULL) as borrowed_copies
        FROM books b";

$params = [];
if (!empty($keyword)) {
    $sql .= " WHERE b.bookName LIKE ? OR b.author LIKE ? OR b.press LIKE ? OR b.isbn LIKE ?";
    $likeKw = "%$keyword%";
    $params = [$likeKw, $likeKw, $likeKw, $likeKw];
}

$sql .= " GROUP BY b.isbn ORDER BY MAX(b.created_at) DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>图书管理系统</title>
    <style>
        /* 样式保持不变，请直接使用之前提供的样式，此处略写以节省空间 */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
        }
        .container {
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        h1 {
            text-align: center;
            color: #1e293b;
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 2.2rem;
        }
        .nav {
            display: flex;
            justify-content: center;
            gap: 1.2rem;
            margin: 2rem 0 3rem;
            flex-wrap: wrap;
        }
        .nav a {
            background: linear-gradient(145deg, #2563eb, #1d4ed8);
            color: white;
            text-decoration: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 1.1rem;
            box-shadow: 0 4px 10px rgba(37,99,235,0.3);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .nav a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37,99,235,0.4);
        }
        .search-section {
            margin: 1.5rem 0 2rem;
            display: flex;
            justify-content: center;
        }
        .search-form {
            display: flex;
            width: 100%;
            max-width: 600px;
            gap: 0.5rem;
        }
        .search-input {
            flex: 1;
            padding: 0.8rem 1.2rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .search-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 0 1.8rem;
            border-radius: 50px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-btn:hover {
            background: #1d4ed8;
        }
        h2 {
            text-align: center;
            color: #334155;
            margin: 2rem 0 1.5rem;
            font-weight: 500;
            position: relative;
        }
        h2:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #2563eb;
            margin: 0.5rem auto 0;
            border-radius: 2px;
        }
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        .book-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
        }
        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0,0,0,0.15);
            border-color: #b1c5e0;
        }
        .book-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }
        .book-meta {
            color: #475569;
            font-size: 0.95rem;
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .book-meta i { width: 20px; color: #64748b; }
        .book-isbn {
            font-family: monospace;
            background: #f1f5f9;
            padding: 0.2rem 0.5rem;
            border-radius: 20px;
            display: inline-block;
            margin: 0.5rem 0;
        }
        .copies-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0.8rem 0;
            padding: 0.5rem 0;
            border-top: 1px dashed #cbd5e1;
            border-bottom: 1px dashed #cbd5e1;
        }
        .copies-badge {
            font-weight: 600;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            font-size: 0.9rem;
        }
        .status-green { background: #dcfce7; color: #166534; }
        .status-yellow { background: #fef9c3; color: #854d0e; }
        .status-red { background: #fee2e2; color: #b91c1c; }
        .card-actions {
            display: flex;
            gap: 0.8rem;
            margin-top: auto;
        }
        .btn {
            flex: 1;
            padding: 0.6rem;
            border: none;
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.2s;
        }
        .btn-delete {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .btn-delete:hover {
            background: #fee2e2;
        }
        .btn-view {
            background: #e6f0ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }
        .no-books {
            text-align: center;
            color: #94a3b8;
            padding: 3rem;
            background: #f8fafc;
            border-radius: 16px;
            margin-top: 2rem;
        }
        .footer {
            margin-top: 2rem;
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 图书管理系统</h1>
        
        <div class="nav">
            <a href="add_book.php">➕ 录入书本</a>
            <a href="borrow.php">📤 借书</a>
            <a href="return.php">📥 还书</a>
            <a href="find_book.php">📥 查书</a>
            <a href="borrow_records.php" class="active">📋 借书记录</a>
        </div>

        <!-- 搜索框 -->
        <div class="search-section">
            <form class="search-form" method="get" action="index.php">
                <input type="text" name="keyword" class="search-input" placeholder="搜索书名、作者、出版社或ISBN..." value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit" class="search-btn">🔍 搜索</button>
                <?php if (!empty($keyword)): ?>
                    <a href="index.php" style="display: inline-flex; align-items: center; padding: 0 1rem; color: #64748b; text-decoration: none;">✖ 清除</a>
                <?php endif; ?>
            </form>
        </div>

        <h2>📖 馆藏图书 <?php if (!empty($keyword)): ?>- 搜索结果 "<?= htmlspecialchars($keyword) ?>"<?php endif; ?></h2>

        <?php if (count($books) > 0): ?>
            <div class="book-grid">
                <?php foreach ($books as $book): 
                    $total = $book['total_copies'];
                    $borrowed = $book['borrowed_copies'];
                    $available = $total - $borrowed;
                    
                    if ($available == $total) {
                        $statusClass = 'status-green';
                        $statusText = '全在';
                    } elseif ($available == 0) {
                        $statusClass = 'status-red';
                        $statusText = '全借出';
                    } else {
                        $statusClass = 'status-yellow';
                        $statusText = '部分在';
                    }
                ?>
                <div class="book-card">
                    <div class="book-title"><?= htmlspecialchars($book['bookName']) ?></div>
                    <div class="book-meta"><i>✍️</i> <?= htmlspecialchars($book['author'] ?: '未知作者') ?></div>
                    <div class="book-meta"><i>🏢</i> <?= htmlspecialchars($book['press'] ?: '未知出版社') ?></div>
                    <div class="book-meta"><i>📅</i> <?= htmlspecialchars($book['pressDate'] ?: '未知日期') ?></div>
                    <div class="book-isbn">ISBN: <?= htmlspecialchars($book['isbn']) ?></div>
                    
                    <div class="copies-info">
                        <span>总 <?= $total ?> 本</span>
                        <span>可借 <?= $available ?> 本</span>
                        <span class="copies-badge <?= $statusClass ?>"><?= $statusText ?></span>
                    </div>

                    <div class="card-actions">
                        <a href="delete_book.php?isbn=<?= urlencode($book['isbn']) ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('确定要删除所有 ISBN 为 <?= htmlspecialchars($book['isbn']) ?> 的图书吗？')">🗑️ 删除全部</a>
                        <a href="javascript:void(0)" class="btn btn-view">🔍 详情</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-books">
                <?php if (!empty($keyword)): ?>
                    📭 没有找到与 "<?= htmlspecialchars($keyword) ?>" 相关的图书
                <?php else: ?>
                    📭 暂无藏书，快去 <a href="add_book.php" style="color:#2563eb;">录入</a> 第一本书吧！
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="footer">—— 扫码即用，轻松管理 ——</div>
    </div>
</body>
</html>