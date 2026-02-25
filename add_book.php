<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>录入新书</title>
    <style>
        /* 样式与上一版相同，略作简化，请保留之前的样式或直接使用之前的样式 */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
            background: linear-gradient(145deg, #e8f0fe, #f0f4fa);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
        }
        .container {
            max-width: 800px;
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
        input[type="text"] {
            width: 100%;
            padding: 1rem 1.2rem;
            font-size: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        input[type="text"]:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.1);
        }
        .preview-card {
            background: #f8fafc;
            border-radius: 24px;
            padding: 2rem;
            margin: 2rem 0;
            border: 1px solid #e2e8f0;
            display: none;
        }
        .preview-header {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .cover {
            flex: 0 0 150px;
        }
        .cover img {
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .info {
            flex: 1;
        }
        .info p {
            margin: 0.8rem 0;
            color: #334155;
        }
        .info strong {
            color: #0f172a;
            width: 100px;
            display: inline-block;
        }
        .btn-save {
            background: linear-gradient(145deg, #059669, #047857);
            color: white;
            border: none;
            padding: 1rem 3rem;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(5,150,105,0.3);
            transition: transform 0.2s;
            margin-top: 1.5rem;
            width: 100%;
        }
        .btn-save:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .btn-save:hover:not(:disabled) {
            transform: translateY(-2px);
        }
        .footer-note {
            text-align: center;
            color: #94a3b8;
            margin-top: 2rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← 返回首页</a>
        <h2>📥 录入新书（同一ISBN可多次录入）</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="message">✅ 图书保存成功！</div>
        <?php endif; ?>

        <div class="form-group">
            <label for="isbn">扫描/输入 ISBN（回车查询）</label>
            <input type="text" id="isbn" name="isbn" placeholder="例如 9787115611833" autofocus>
        </div>

        <div id="previewCard" class="preview-card">
            <div class="preview-header">
                <div class="cover" id="coverContainer"></div>
                <div class="info" id="infoContainer"></div>
            </div>
            <button id="saveBtn" class="btn-save" disabled>💾 保存到馆藏</button>
        </div>
        <div class="footer-note">扫码枪直接扫描后回车，自动填充；同一ISBN可多次录入增加副本</div>
    </div>

    <script>
        const isbnInput = document.getElementById('isbn');
        const previewCard = document.getElementById('previewCard');
        const coverContainer = document.getElementById('coverContainer');
        const infoContainer = document.getElementById('infoContainer');
        const saveBtn = document.getElementById('saveBtn');

        let currentBookData = null;

        isbnInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const isbn = this.value.trim();
                if (!isbn) return;
                fetchBookInfo(isbn);
            }
        });

        function fetchBookInfo(isbn) {
            fetch(`api_proxy.php?isbn=${encodeURIComponent(isbn)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.code === 0 && data.data) {
                        displayPreview(data.data);
                    } else {
                        alert('未查询到图书信息，请检查ISBN');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('查询失败，请稍后重试');
                });
        }

        function displayPreview(bookData) {
            currentBookData = bookData;
            let pictureUrl = '';
            if (bookData.pictures) {
                try {
                    const parsed = JSON.parse(bookData.pictures);
                    pictureUrl = Array.isArray(parsed) ? parsed[0] : bookData.pictures;
                } catch {
                    pictureUrl = bookData.pictures;
                }
            }

            coverContainer.innerHTML = pictureUrl 
                ? `<img src="${pictureUrl}" alt="封面">` 
                : '<div style="background:#e2e8f0; height:180px; display:flex; align-items:center; justify-content:center; border-radius:16px;">📷 暂无封面</div>';

            infoContainer.innerHTML = `
                <p><strong>ISBN</strong> ${bookData.isbn || ''}</p>
                <p><strong>书名</strong> ${bookData.bookName || ''}</p>
                <p><strong>作者</strong> ${bookData.author || ''}</p>
                <p><strong>出版社</strong> ${bookData.press || ''}</p>
                <p><strong>出版日期</strong> ${bookData.pressDate || ''}</p>
                <p><strong>价格</strong> ${bookData.price ? '¥' + (bookData.price/100).toFixed(2) : ''}</p>
            `;
            previewCard.style.display = 'block';
            saveBtn.disabled = false;
        }

        saveBtn.addEventListener('click', function() {
            if (!currentBookData) return;
            let pictureUrl = '';
            if (currentBookData.pictures) {
                try {
                    const parsed = JSON.parse(currentBookData.pictures);
                    pictureUrl = Array.isArray(parsed) ? parsed[0] : currentBookData.pictures;
                } catch {
                    pictureUrl = currentBookData.pictures;
                }
            }

            const formData = new FormData();
            formData.append('isbn', currentBookData.isbn || '');
            formData.append('bookName', currentBookData.bookName || '');
            formData.append('author', currentBookData.author || '');
            formData.append('press', currentBookData.press || '');
            formData.append('pressDate', currentBookData.pressDate || '');
            formData.append('picture', pictureUrl);

            fetch('save_book.php', { method: 'POST', body: formData })
                .then(res => {
                    if (res.redirected) window.location.href = res.url;
                    else return res.text().then(t => { throw new Error(t); });
                })
                .catch(err => alert('保存失败：' + err.message));
        });
    </script>
</body>
</html>