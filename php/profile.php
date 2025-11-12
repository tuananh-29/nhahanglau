<?php
include_once 'connect.php';
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
$user = $_SESSION['user'];
$kh = null;
$res = $conn->query("SELECT TenKH, Ngaythamgia, Doanhso, Diemtichluy FROM khachhang WHERE ID_ND = " . intval($user['id']) . " LIMIT 1");
if($res && $res->num_rows>0) $kh = $res->fetch_assoc();
?>
<?php include 'header.php'; ?>
<div style="padding:20px;font-family:inherit;">
<h2>Thông tin cá nhân</h2>
<p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
<p><strong>Vai trò:</strong> <?= htmlspecialchars($user['vaitro']) ?></p>
<?php if($kh): ?>
    <p><strong>Tên KH:</strong> <?= htmlspecialchars($kh['TenKH']) ?></p>
    <p><strong>Ngày tham gia:</strong> <?= htmlspecialchars($kh['Ngaythamgia']) ?></p>
    <p><strong>Điểm:</strong> <?= htmlspecialchars($kh['Diemtichluy']) ?></p>
<?php else: ?>
    <p>Chưa có hồ sơ khách hàng.</p>
<?php endif; ?>
</div>
</body>
</html>
