<?php
include 'php/connect.php'; // kết nối CSDL

// --- Kiểm tra xem có id để hiển thị chi tiết ---
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM monan WHERE ID_MonAn = $id";
    $result_detail = $conn->query($sql);

    if ($result_detail && $result_detail->num_rows > 0) {
        $row_detail = $result_detail->fetch_assoc();
    } else {
        echo "Không tìm thấy món ăn!";
        exit;
    }
}

// --- Phân trang ---
$limit = 6; // 6 món/trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Lấy danh sách món ăn cho trang hiện tại (nếu không phải xem chi tiết)
if (!isset($row_detail)) {
    $sql = "SELECT ID_MonAn, TenMon, DonGia, Loai, TrangThai, HinhAnh 
            FROM monan 
            LIMIT $start, $limit";
    $result = $conn->query($sql);

    $total_result = $conn->query("SELECT COUNT(*) AS total FROM monan")->fetch_assoc()['total'];
    $total_page = ceil($total_result / $limit);
}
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
<?php
if (isset($row_detail)) {
    // --- Hiển thị chi tiết món ăn ---
    $img = !empty($row_detail['HinhAnh']) ? './images/'.$row_detail['HinhAnh'] : './images/default_lau.webp';
    echo '<div style="text-align:center; padding:2rem;">';
    echo '<h2>'.htmlspecialchars($row_detail['TenMon']).'</h2>';
    echo '<img src="'.htmlspecialchars($img).'" alt="'.htmlspecialchars($row_detail['TenMon']).'" style="width:400px;height:300px;object-fit:cover;border-radius:10px;">';
    echo '<p>Giá: '.number_format($row_detail['DonGia'],0,',','.').' đ</p>';
    echo '<p>Loại: '.htmlspecialchars($row_detail['Loai']).'</p>';
    echo '<p>Trạng thái: '.htmlspecialchars($row_detail['TrangThai']).'</p>';
    echo '<a href="menu.php">Quay lại thực đơn</a>';
    echo '</div>';

} else {
    // --- Hiển thị danh sách món ăn ---
    echo '<section style="text-align:center; padding: 2rem 0;">';
    echo '<h2>Thực Đơn Nhà Hàng</h2>';
    echo '<p>Chọn món yêu thích của bạn và thêm vào giỏ hàng</p>';
    echo '</section>';

    echo '<div class="container" style="max-width:1100px;margin:auto;">';
    echo '<div class="menu-grid">';

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $img = !empty($row['HinhAnh']) ? './images/'.$row['HinhAnh'] : './images/default_lau.webp';
            echo '<div class="menu-card">';
            echo '<img src="'.htmlspecialchars($img).'" alt="'.htmlspecialchars($row['TenMon']).'">';
            echo '<h3><a href="menu.php?id='.$row['ID_MonAn'].'">'.htmlspecialchars($row['TenMon']).'</a></h3>';
            echo '<p>'.number_format($row['DonGia'], 0, ',', '.').' đ</p>';
            echo '<small>Loại: '.htmlspecialchars($row['Loai']).'</small>';
            echo '</div>';
        }
    } else {
        echo "<p style='text-align:center'>Chưa có món ăn nào trong cơ sở dữ liệu.</p>";
    }

    echo '</div>'; // menu-grid
    echo '</div>'; // container

    // --- Phân trang ---
    if ($total_page > 1) {
        echo '<div class="pagination" style="text-align:center; margin:20px 0;">';
        for ($i = 1; $i <= $total_page; $i++) {
            if ($i == $page) {
                echo "<strong>$i</strong> ";
            } else {
                echo '<a href="?page='.$i.'">'.$i.'</a> ';
            }
        }
        echo '</div>';
    }
}
?>
</main>

<footer>
    <p style="text-align:center; padding:1rem 0;">&copy; 2025 Lẩu Nổi Tiếng. Tất cả các quyền được bảo lưu.</p>
</footer>
</body>
</html>

