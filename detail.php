<?php
include 'php/connect.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM monan WHERE ID_MonAn=$id LIMIT 1";
$result = $conn->query($sql);
$row = $result ? $result->fetch_assoc() : null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Món Ăn Chi Tiết</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'php/header.php'; ?>
    <main>
        <div style="max-width:600px;margin:2rem auto;padding:2rem;border:1px solid #eee;">
            <?php if ($row): ?>
                <img src="public/default_lau.jpg" alt="Món ăn" style="width:100%;margin-bottom:1rem;">
                <h2><?=htmlspecialchars($row['TenMon'])?></h2>
                <p>Giá: <?=number_format($row['DonGia'],0,',','.')?>đ</p>
                <p>Loại: <?=$row['Loai']?></p>
                <p>Trạng thái: <?=$row['TrangThai']?></p>
                <p>Mô tả: <?=isset($row['MoTa']) ? $row['MoTa'] : "Chưa có mô tả."?></p>
                <a href="menu.php" class="btn">Quay lại thực đơn</a>
            <?php else: ?>
                <p>Không tìm thấy món ăn!</p>
            <?php endif; ?>
        </div>
    </main>
    <footer>
        <p>&copy; 2025 Lẩu Nổi Tiếng. Tất cả các quyền được bảo lưu.</p>
    </footer>
</body>
</html>