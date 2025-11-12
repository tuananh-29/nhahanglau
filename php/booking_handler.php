<?php
session_start();

// Kiểm tra phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Truy cập không hợp lệ!');
}

// Kiểm tra CAPTCHA
$user_captcha = $_POST['captcha_code'] ?? '';
$stored_captcha = $_SESSION['captcha_code'] ?? '';

if (empty($user_captcha) || empty($stored_captcha)) {
    die('Mã xác thực không tồn tại! <a href="../booking.php">Quay lại</a>');
}

// So sánh CAPTCHA (không phân biệt hoa thường)
if (strtoupper(trim($user_captcha)) !== strtoupper(trim($stored_captcha))) {
    // Xóa mã cũ để người dùng phải nhập mã mới
    unset($_SESSION['captcha_code']);
    die('Sai mã xác thực! <a href="../booking.php">Quay lại</a>');
}

// Xóa mã CAPTCHA sau khi kiểm tra (bảo mật)
unset($_SESSION['captcha_code']);

// Lấy và validate dữ liệu form
$fullname = trim($_POST['fullname'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$guests = intval($_POST['guests'] ?? 0);
$datetime = $_POST['datetime'] ?? '';

// Kiểm tra dữ liệu rỗng
if (empty($fullname) || empty($phone) || empty($datetime) || $guests <= 0) {
    die('Vui lòng điền đầy đủ thông tin! <a href="../booking.php">Quay lại</a>');
}

// Validate số điện thoại (Việt Nam)
$phone_pattern = '/^(0|\+84)[3|5|7|8|9][0-9]{8}$/';
if (!preg_match($phone_pattern, str_replace(' ', '', $phone))) {
    die('Số điện thoại không hợp lệ! <a href="../booking.php">Quay lại</a>');
}

// Validate số người
if ($guests < 1 || $guests > 20) {
    die('Số người phải từ 1 đến 20! <a href="../booking.php">Quay lại</a>');
}

// Validate ngày giờ
$selected_date = strtotime($datetime);
$current_date = time();
if ($selected_date <= $current_date) {
    die('Thời gian đặt bàn phải sau thời điểm hiện tại! <a href="../booking.php">Quay lại</a>');
}

// TODO: Kết nối database và lưu thông tin đặt bàn
// Ví dụ:
// $conn = new mysqli("localhost", "username", "password", "database");
// $stmt = $conn->prepare("INSERT INTO bookings (fullname, phone, guests, datetime) VALUES (?, ?, ?, ?)");
// $stmt->bind_param("ssis", $fullname, $phone, $guests, $datetime);
// $stmt->execute();

// Hiển thị thông báo thành nghiệm
echo "
<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>Đặt Bàn Thành Công</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .success { color: #28a745; font-size: 1.5rem; margin-bottom: 20px; }
        .info { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px auto; max-width: 500px; text-align: left; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px; }
    </style>
</head>
<body>
    <div class='success'>✅ Đặt bàn thành công!</div>
    
    <div class='info'>
        <strong>Thông tin đặt bàn:</strong><br>
        Họ tên: $fullname<br>
        SĐT: $phone<br>
        Số người: $guests<br>
        Thời gian: " . date('H:i d/m/Y', strtotime($datetime)) . "
    </div>
    
    <p>Cảm ơn bạn đã đặt bàn! Chúng tôi sẽ liên hệ xác nhận trong ít phút.</p>
    
    <a href='../booking.php' class='btn'>Đặt Bàn Mới</a>
    <a href='../index.php' class='btn'>Về Trang Chủ</a>
</body>
</html>
";
?>