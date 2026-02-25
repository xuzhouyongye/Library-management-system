<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>还书</title>
    <style>
        /* 样式与上一版相同，略 */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
            background: linear-gradient(145deg, #ecfdf5, #e6f7f0);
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
            border-color: #059669;
            box-shadow: 0 0 0 4px rgba(5,150,105,0.1);
        }
        .result-card {
            background: #f0fdf4;
            border-radius: 24px;
            padding: 2rem;
            margin: 2rem 0;
            border-left: 6px solid #059669;
            display: none;
            text-align: center;
        }
        .result-card.success { background: #f0fdf4; border-left-color: #059669; }
        .result-card.error { background: #fef2f2; border-left-color: #b91c1c; }
        .result-card h3 {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        .info-row {
            background: white;
            border-radius: 16px;
            padding: 1rem;
            margin: 1rem 0;
            text-align: left;
        }
        .info-row p {
            margin: 0.5rem 0;
        }
        .badge {
            background: #059669;
            color: white;
            padding: 0.3rem 1.5rem;
            border-radius: 50px;
            display: inline-block;
            font-size: 1.2rem;
            font-weight: 600;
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
        <h2>📥 还书处理</h2>

        <div class="form-group">
            <label for="isbn">扫描/输入 ISBN（回车还书）</label>
            <input type="text" id="isbn" name="isbn" placeholder="扫描书本条形码" autofocus>
        </div>

        <div id="resultCard" class="result-card">
            <h3 id="resultIcon"></h3>
            <div id="resultContent" class="info-row"></div>
        </div>
        <div class="hint">扫描后自动完成还书并显示借阅时长</div>
    </div>

    <script>
        const isbnInput = document.getElementById('isbn');
        const resultCard = document.getElementById('resultCard');
        const resultIcon = document.getElementById('resultIcon');
        const resultContent = document.getElementById('resultContent');

        isbnInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const isbn = this.value.trim();
                if (isbn) returnBook(isbn);
            }
        });

        function returnBook(isbn) {
            const formData = new FormData();
            formData.append('isbn', isbn);

            fetch('return_process.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                resultCard.style.display = 'block';
                if (data.success) {
                    resultCard.className = 'result-card success';
                    resultIcon.innerHTML = '✅ 还书成功';
                    resultContent.innerHTML = `
                        <p><strong>借阅人：</strong> ${data.borrow_name}</p>
                        <p><strong>借出时间：</strong> ${data.borrow_time}</p>
                        <p><strong>归还时间：</strong> ${data.return_time}</p>
                        <p style="font-size:1.5rem; margin-top:1rem;"><span class="badge">📅 总时长 ${data.total_days}</span></p>
                    `;
                } else {
                    resultCard.className = 'result-card error';
                    resultIcon.innerHTML = '❌ 还书失败';
                    resultContent.innerHTML = `<p>${data.message}</p>`;
                }
                isbnInput.value = '';
                isbnInput.focus();
            })
            .catch(err => {
                resultCard.style.display = 'block';
                resultCard.className = 'result-card error';
                resultIcon.innerHTML = '❌ 请求异常';
                resultContent.innerHTML = `<p>${err.message}</p>`;
            });
        }
    </script>
</body>
</html>