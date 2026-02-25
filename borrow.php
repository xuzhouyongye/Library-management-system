<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>借书</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
            background: linear-gradient(145deg, #fff9ed, #fef2e8);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
        }
        .container {
            max-width: 700px;
            width: 100%;
            background: white;
            border-radius: 32px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 2rem 2.5rem;
        }
        h2 {
            font-size: 2rem;
            color: #1e293b;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover { text-decoration: underline; }
        .message {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 1rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            font-weight: 600;
            color: #334155;
            display: block;
            margin-bottom: 0.5rem;
        }
        input {
            width: 100%;
            padding: 1rem 1.2rem;
            font-size: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        input:focus {
            border-color: #d97706;
            box-shadow: 0 0 0 4px rgba(217,119,6,0.1);
        }
        .book-panel {
            background: #fef3e2;
            border-radius: 24px;
            padding: 1.5rem;
            margin: 2rem 0;
            border-left: 6px solid #d97706;
            display: none;
        }
        .book-panel h3 {
            color: #92400e;
            margin-bottom: 1rem;
        }
        .book-detail {
            background: white;
            padding: 1rem;
            border-radius: 16px;
            margin: 1rem 0;
        }
        .availability {
            font-weight: 600;
            margin: 0.5rem 0 1rem;
        }
        .inline-form {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }
        .inline-form input {
            background: white;
        }
        .btn-submit {
            background: linear-gradient(145deg, #d97706, #b45309);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(217,119,6,0.3);
            transition: transform 0.2s;
            margin-top: 0.5rem;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
        }
        .hint {
            color: #6b7280;
            font-size: 0.9rem;
            text-align: center;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← 返回首页</a>
        <h2>📤 借书登记</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="message">✅ 借书成功！</div>
        <?php endif; ?>

        <div class="form-group">
            <label for="isbn">扫描/输入 ISBN（回车查询书籍）</label>
            <input type="text" id="isbn" name="isbn" placeholder="扫描书本条形码" autofocus>
        </div>

        <div id="bookPanel" class="book-panel">
            <h3>📖 书籍信息确认</h3>
            <div id="bookDetail" class="book-detail"></div>
            <div id="availabilityInfo" class="availability"></div>
            <form id="borrowForm" action="borrow_save.php" method="post" class="inline-form">
                <input type="hidden" name="isbn" id="hiddenIsbn">
                <input type="number" name="days" placeholder="借阅天数" min="1" required>
                <input type="text" name="name" placeholder="借阅人姓名" required>
                <input type="text" name="phone" placeholder="手机号码" required>
                <button type="submit" class="btn-submit" id="submitBtn">📌 确认借书</button>
            </form>
        </div>
        <div class="hint">扫码后显示书籍信息及可借数量</div>
    </div>

    <script>
        const isbnInput = document.getElementById('isbn');
        const bookPanel = document.getElementById('bookPanel');
        const bookDetail = document.getElementById('bookDetail');
        const availabilityInfo = document.getElementById('availabilityInfo');
        const hiddenIsbn = document.getElementById('hiddenIsbn');
        const submitBtn = document.getElementById('submitBtn');

        isbnInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const isbn = this.value.trim();
                if (isbn) checkBook(isbn);
            }
        });

        function checkBook(isbn) {
            fetch(`check_book.php?isbn=${encodeURIComponent(isbn)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        const b = data.book;
                        const total = data.total_copies || 1;  // 总数由后端返回
                        const borrowed = data.borrowed_copies || 0;
                        const available = total - borrowed;

                        bookDetail.innerHTML = `
                            <strong style="font-size:1.2rem;">${b.bookName}</strong><br>
                            <span style="color:#4b5563;">作者：${b.author || '未知'}</span><br>
                            <span style="color:#4b5563;">出版社：${b.press || '未知'}</span><br>
                            <span style="color:#6b7280; font-family:monospace;">ISBN: ${b.isbn}</span>
                        `;
                        availabilityInfo.innerHTML = `馆藏 ${total} 本，可借 ${available} 本`;
                        hiddenIsbn.value = b.isbn;

                        if (available > 0) {
                            submitBtn.disabled = false;
                            availabilityInfo.style.color = '#166534';
                        } else {
                            submitBtn.disabled = true;
                            availabilityInfo.style.color = '#b91c1c';
                            availabilityInfo.innerHTML += '（无可借副本）';
                        }

                        bookPanel.style.display = 'block';
                    } else {
                        alert('本书目不存在于库中，请先录入');
                        bookPanel.style.display = 'none';
                    }
                })
                .catch(() => alert('查询失败，请稍后重试'));
        }
    </script>
</body>
</html>