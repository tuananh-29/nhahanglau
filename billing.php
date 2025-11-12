<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa Đơn - Nhà Hàng Lẩu Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'php/header.php'; ?>

    <main>
        <section class="features" style="padding-top:2rem;">
            <h2>Hóa Đơn Của Bạn</h2>
            <p>Danh sách món đã chọn từ giỏ hàng</p>

            <table style="width:60%;margin:auto;border-collapse:collapse;">
                <thead>
                    <tr style="background:#b22222;color:white;">
                        <th style="padding:8px;">Tên Món</th>
                        <th style="padding:8px;">Giá</th>
                    </tr>
                </thead>
                <tbody id="billList"></tbody>
                <tfoot>
                    <tr>
                        <td style="text-align:right;padding:8px;font-weight:bold;">Tổng cộng:</td>
                        <td style="padding:8px;font-weight:bold;" id="billTotal">0đ</td>
                    </tr>
                </tfoot>
            </table>

            <div style="text-align:center;margin-top:20px;">
                <button class="btn" onclick="localStorage.removeItem('cart');location.reload();">Xóa Giỏ Hàng</button>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Lẩu Nổi Tiếng. Tất cả các quyền được bảo lưu.</p>
    </footer>

    <script src="js/billing.js"></script>
</body>
</html>
