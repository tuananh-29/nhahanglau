<?php
// php/connect.php
// Kết nối DB dùng trong project
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nha_hang_lau_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    // Khi có lỗi kết nối, dừng và in ra thông báo rõ ràng (chỉ dev)
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Bắt đầu session (nếu đã bắt rồi thì không sao)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
