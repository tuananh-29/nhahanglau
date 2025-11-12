<?php
include 'php/connect.php'; // kết nối CSDL

$sql = "SELECT ID_MonAn, TenMon, DonGia, Loai, TrangThai FROM monan";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thực Đơn - Nhà Hàng Lẩu Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'php/header.php'; ?>

    <main>
        <section style="text-align:center; padding: 2rem 0;">
            <h2>Thực Đơn Nhà Hàng</h2>
            <p>Chọn món yêu thích của bạn và thêm vào giỏ hàng</p>
        </section>

        <div class="container" style="max-width:1100px;margin:auto;">
            <div class="menu-grid">
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="menu-card">';
                        // nếu bạn có cột HinhAnh trong DB, thay dòng dưới bằng <img src="images/'.$row['HinhAnh'].'">
                        echo '<img src="public/default_lau.jpg" alt="Món ăn">';
                        echo '<h3>'.htmlspecialchars($row['TenMon']).'</h3>';
                        echo '<p>'.number_format($row['DonGia'], 0, ',', '.').'đ</p>';
                        echo '<small>Loại: '.htmlspecialchars($row['Loai']).'</small>';
                        echo '</div>';
                    }
                } else {
                    echo "<p style='text-align:center'>Chưa có món ăn nào trong cơ sở dữ liệu.</p>";
                }
                ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Lẩu Nổi Tiếng. Tất cả các quyền được bảo lưu.</p>
    </footer>
</body>
</html>
