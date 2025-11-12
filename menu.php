<?php
include 'php/connect.php'; // kết nối CSDL

// XỬ LÝ PHÂN TRANG
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 8; // số món mỗi trang
$start = ($page - 1) * $perPage;
$sql_count = "SELECT COUNT(*) as t FROM monan";
$res_count = $conn->query($sql_count);
$total = $res_count->fetch_assoc()['t'];
$totalPages = ceil($total / $perPage);

$sql = "SELECT ID_MonAn, TenMon, DonGia, Loai, TrangThai FROM monan LIMIT $start, $perPage";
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
                        echo '<img src="public/default_lau.jpg" alt="Món ăn">';
                        // THÊM LIÊN KẾT ĐẾN trang chi tiết món mới
                        echo '<h3><a href="detail.php?id='.$row['ID_MonAn'].'" style="text-decoration:none;color:#b22222;">'.htmlspecialchars($row['TenMon']).'</a></h3>';
                        echo '<p>'.number_format($row['DonGia'], 0, ',', '.').'đ</p>';
                        echo '<small>Loại: '.htmlspecialchars($row['Loai']).'</small>';
                        echo '</div>';
                    }
                } else {
                    echo "<p style='text-align:center'>Chưa có món ăn nào trong cơ sở dữ liệu.</p>";
                }
                ?>
            </div>
            <!-- HIỂN THỊ PHÂN TRANG -->
            <div style="text-align:center;margin:2rem 0;">
                <?php
                for ($i=1; $i<=$totalPages; $i++) {
                    if ($i == $page) {
                        echo "<span style='margin:0 5px;font-weight:bold;color:#b22222;'>$i</span>";
                    } else {
                        echo "<a href='?page=$i' style='margin:0 5px;text-decoration:none;'>$i</a>";
                    }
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