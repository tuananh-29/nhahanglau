<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Bàn - Nhà Hàng Lẩu Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: php/login.php');
    exit();
}
?>
    <?php include 'php/header.php'; ?>

    <main>
        <section class="features" style="padding-top:2rem;">
            <h2>Đặt Bàn Trực Tuyến</h2>
            <p>Hãy để chúng tôi sắp xếp chỗ ngồi tốt nhất cho bạn!</p>

            <form id="bookingForm" style="max-width:500px;margin:auto;text-align:left;">
    <label>Họ tên:</label><br>
    <input type="text" name="name" required style="width:100%;padding:8px;"><br><br>
    <label>Số điện thoại:</label><br>
    <input type="text" name="phone" required style="width:100%;padding:8px;"><br><br>
    <label>Số người:</label><br>
    <input type="number" name="amount" required min="1" style="width:100%;padding:8px;"><br><br>
    <label>Ngày & giờ:</label><br>
    <input type="datetime-local" name="datetime" required style="width:100%;padding:8px;"><br><br>
    <label>Nhập mã xác thực:</label><br>
    <input type="text" name="captcha" required style="width:40%;padding:8px;display:inline-block;">
    <img src="captcha.php" alt="CAPTCHA" style="vertical-align:middle;"><br><br>
    <button class="btn" type="submit" style="width:100%;">Đặt Bàn</button>
</form>

            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Lẩu Nổi Tiếng. Tất cả các quyền được bảo lưu.</p>
    </footer>

    <script src="js/booking.js"></script>
</body>
</html>
