<?php
session_start();
include_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $guests = $_POST['guests'] ?? '';
    $datetime = $_POST['datetime'] ?? '';
    $captcha_input = $_POST['captcha_code'] ?? '';

    // Kiểm tra CAPTCHA
    if (!isset($_SESSION['captcha_code']) || strtoupper($captcha_input) !== $_SESSION['captcha_code']) {
        die('Mã xác thực không đúng. <a href="../booking.php">Thử lại</a>');
    }

    // Xóa CAPTCHA sau khi check để tránh dùng lại
    unset($_SESSION['captcha_code']);

    // TODO: lưu thông tin đặt bàn vào database
    // $stmt = $conn->prepare("INSERT INTO booking (...) VALUES (...)");
    // $stmt->execute();

    echo "Đặt bàn thành công!"; 
}
?>
