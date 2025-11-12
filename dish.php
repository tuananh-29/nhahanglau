<?php
include_once __DIR__ . '/php/connect.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: menu.php'); exit;
}
$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT id, name, summary, description, price, image, created_at FROM monan WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    include_once __DIR__ . '/php/header.php';
    echo '<main style="padding:20px;"><p>Không tìm thấy món ăn.</p></main>';
    exit;
}
$item = $res->fetch_assoc();
?>
<?php include_once __DIR__ . '/php/header.php'; ?>
<main style="padding:20px;">
  <a href="menu.php">&laquo; Về thực đơn</a>
  <h1><?php echo htmlspecialchars($item['name']); ?></h1>
  <small><?php echo htmlspecialchars($item['created_at']); ?></small>
  <div style="display:flex;gap:20px;margin-top:12px;">
    <div style="flex:0 0 360px;">
      <?php if (!empty($item['image']) && file_exists(__DIR__ . '/' . $item['image'])): ?>
        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="" style="width:100%;object-fit:cover;">
      <?php else: ?>
        <div style="width:100%;height:240px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;color:#999;">No image</div>
      <?php endif; ?>
    </div>
    <div style="flex:1;">
      <p style="font-size:1.05em;"><?php echo nl2br(htmlspecialchars($item['description'] ?? $item['summary'])); ?></p>
      <p style="font-weight:bold;margin-top:8px;">Giá: <?php echo number_format($item['price']); ?>₫</p>

      <!-- Ví dụ nút Đặt món/Đặt bàn (kiểm tra đăng nhập) -->
      <div style="margin-top:16px;">
        <a href="booking.php?dish_id=<?php echo $item['id']; ?>" class="btn">Đặt bàn / Đặt món</a>
      </div>
    </div>
  </div>
</main>
