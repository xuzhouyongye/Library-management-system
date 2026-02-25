<?php
require 'config.php';

// 查询所有借书记录，关联书籍表获取书名
$sql = "SELECT 
            r.*,
            (SELECT bookName FROM books WHERE isbn = r.isbn LIMIT 1) as bookName
        FROM borrow_records r
        ORDER BY r.borrow_time DESC";
$stmt = $pdo->query($sql);
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>借书记录</title>
    <style>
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
        .nav a.active {
            background: #059669;
            box-shadow: 0 4px 10px rgba(5,150,105,0.3);
        }
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        h2 {
            color: #334155;
            font-weight: 500;
            position: relative;
            margin: 0;
        }
        h2:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #2563eb;
            margin-top: 0.5rem;
            border-radius: 2px;
        }
        .btn-batch {
            background: linear-gradient(145deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(37,99,235,0.3);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-batch:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37,99,235,0.4);
        }
        .table-wrapper {
            overflow-x: auto;
            margin-top: 2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        th {
            background: #f8fafc;
            color: #1e293b;
            font-weight: 600;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        tr:hover {
            background: #f1f5f9;
        }
        .status-badge {
            display: inline-block;
            padding: 0.25rem 1rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-returned {
            background: #dcfce7;
            color: #166534;
        }
        .status-borrowed {
            background: #fee2e2;
            color: #b91c1c;
        }
        .status-overdue {
            background: #fee2e2;
            color: #b91c1c;
            font-weight: 600;
        }
        .due-date {
            font-weight: 500;
        }
        .overdue {
            color: #b91c1c;
            font-weight: 600;
        }
        .btn-remind {
            background: #e6f0ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
            padding: 0.4rem 1rem;
            border-radius: 30px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-remind:hover {
            background: #dbeafe;
        }
        .btn-remind:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .no-data {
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

        /* 模态框样式 */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 24px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .modal-content h3 {
            color: #1e293b;
            margin-bottom: 1.5rem;
        }
        .modal-content label {
            display: block;
            margin: 1rem 0;
            color: #334155;
        }
        .modal-content input[type="checkbox"] {
            margin-right: 0.5rem;
        }
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
        }
        .modal-actions button {
            padding: 0.6rem 1.5rem;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-confirm {
            background: #2563eb;
            color: white;
        }
        .btn-confirm:hover {
            background: #1d4ed8;
        }
        .btn-cancel {
            background: #e2e8f0;
            color: #334155;
        }
        .btn-cancel:hover {
            background: #cbd5e1;
        }
        #smsResult {
            margin-top: 1rem;
            padding: 0.5rem;
            border-radius: 8px;
            text-align: center;
        }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #b91c1c; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 图书管理系统</h1>
        
        <div class="nav">
            <a href="index.php">🏠 主页</a>
            <a href="add_book.php">➕ 录入书本</a>
            <a href="borrow.php">📤 借书</a>
            <a href="return.php">📥 还书</a>
            <a href="borrow_records.php" class="active">📋 借书记录</a>
        </div>

        <div class="header-actions">
            <h2>📋 全部借书记录</h2>
            <button id="batchRemindBtn" class="btn-batch">📨 批量短信通知</button>
        </div>

        <?php if (count($records) > 0): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>借阅人</th>
                            <th>联系方式</th>
                            <th>书名</th>
                            <th>ISBN</th>
                            <th>借书时间</th>
                            <th>应还时间</th>
                            <th>实际归还时间</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $record): 
                            $borrowTime = new DateTime($record['borrow_time']);
                            $dueDate = clone $borrowTime;
                            $dueDate->modify("+{$record['borrow_days']} days");
                            $today = new DateTime();
                            $isReturned = $record['return_time'] !== null;
                            $isOverdue = (!$isReturned) && ($today > $dueDate);
                            
                            if ($isReturned) {
                                $statusText = '已归还';
                                $statusClass = 'status-returned';
                            } elseif ($isOverdue) {
                                $statusText = '逾期未还';
                                $statusClass = 'status-overdue';
                            } else {
                                $statusText = '借出中';
                                $statusClass = 'status-borrowed';
                            }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($record['borrower_name']) ?></td>
                            <td><?= htmlspecialchars($record['borrower_phone']) ?></td>
                            <td><?= htmlspecialchars($record['bookName'] ?: '未知书名') ?></td>
                            <td><?= htmlspecialchars($record['isbn']) ?></td>
                            <td><?= htmlspecialchars($record['borrow_time']) ?></td>
                            <td class="<?= $isOverdue ? 'overdue' : '' ?>"><?= $dueDate->format('Y-m-d H:i') ?></td>
                            <td><?= $record['return_time'] ? htmlspecialchars($record['return_time']) : '—' ?></td>
                            <td><span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span></td>
                            <td>
                                <?php if (!$isReturned): ?>
                                    <button class="btn-remind" data-record-id="<?= $record['id'] ?>">📨 提醒</button>
                                <?php else: ?>
                                    <span style="color:#94a3b8;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-data">
                📭 暂无借书记录
            </div>
        <?php endif; ?>
        <div class="footer">—— 扫码即用，轻松管理 ——</div>
    </div>

    <!-- 批量提醒模态框 -->
    <div id="smsModal" class="modal">
        <div class="modal-content">
            <h3>发送批量提醒短信</h3>
            <form id="smsForm">
                <label>
                    <input type="checkbox" name="days_before" value="3"> 3天到期的用户
                </label>
                <label>
                    <input type="checkbox" name="overdue" value="1"> 超过期限的用户
                </label>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" id="cancelBtn">取消</button>
                    <button type="submit" class="btn-confirm">确认提醒</button>
                </div>
            </form>
            <div id="smsResult"></div>
        </div>
    </div>

    <script>
        // 批量提醒模态框控制
        const modal = document.getElementById('smsModal');
        const batchBtn = document.getElementById('batchRemindBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const smsForm = document.getElementById('smsForm');
        const smsResult = document.getElementById('smsResult');

        batchBtn.addEventListener('click', () => {
            modal.style.display = 'flex';
        });

        cancelBtn.addEventListener('click', () => {
            modal.style.display = 'none';
            smsResult.innerHTML = '';
        });

        smsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            smsResult.innerHTML = '发送中...';

            fetch('send_reminder.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                const className = data.success ? 'success' : 'error';
                let html = `<div class="${className}">${data.message}</div>`;
                if (data.errors && data.errors.length > 0) {
                    html += '<ul>' + data.errors.map(e => `<li>${e}</li>`).join('') + '</ul>';
                }
                smsResult.innerHTML = html;
                if (data.success) {
                    // 可选：2秒后关闭模态框
                    setTimeout(() => {
                        modal.style.display = 'none';
                        smsResult.innerHTML = '';
                    }, 3000);
                }
            })
            .catch(err => {
                smsResult.innerHTML = `<div class="error">请求失败：${err.message}</div>`;
            });
        });

        // 单个提醒按钮
        document.querySelectorAll('.btn-remind').forEach(btn => {
            btn.addEventListener('click', function() {
                const recordId = this.dataset.recordId;
                if (!confirm('确定向该借阅人发送提醒短信吗？')) return;

                const formData = new FormData();
                formData.append('record_id', recordId);

                // 可暂时禁用按钮避免重复点击
                this.disabled = true;
                const originalText = this.innerText;
                this.innerText = '发送中...';

                fetch('send_reminder_single.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        this.innerText = '已提醒';
                    } else {
                        this.disabled = false;
                        this.innerText = originalText;
                    }
                })
                .catch(err => {
                    alert('请求失败：' + err.message);
                    this.disabled = false;
                    this.innerText = originalText;
                });
            });
        });
    </script>
</body>
</html>