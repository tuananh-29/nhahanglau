<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm Kiếm Món Ăn</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'php/header.php'; ?>
    <main>
        <section style="text-align:center; padding: 2rem;">
            <h2>Tìm kiếm món ăn</h2>
            <input type="text" id="searchInput" placeholder="Nhập tên món..." style="padding:10px;width:250px;">
            <button class="btn" id="btnSearch">Tìm</button>
        </section>

        <div class="container" style="max-width:1000px;margin:auto;">
            <div id="resultList" class="menu-grid"></div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Lẩu Nổi Tiếng. Tất cả các quyền được bảo lưu.</p>
    </footer>

    <script>
    document.getElementById("btnSearch").addEventListener("click", async () => {
        const q = document.getElementById("searchInput").value.trim();
        if (!q) return alert("Nhập từ khóa tìm kiếm!");
        const res = await fetch("php/search.php?q=" + encodeURIComponent(q));
        const data = await res.json();
        const list = document.getElementById("resultList");
        if (data.count === 0) {
            list.innerHTML = "<p>Không tìm thấy món nào phù hợp.</p>";
        } else {
            list.innerHTML = data.results.map(r => `
                <div class="menu-card">
                    <h3>${r.TenMon}</h3>
                    <p>${r.DonGia.toLocaleString()}đ</p>
                    <small>${r.Loai}</small>
                </div>
            `).join("");
        }
    });
    </script>
</body>
</html>
