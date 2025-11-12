<?php
// php/register.php
include_once __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($conn) || $conn === null) {
        die('Lỗi: không thể kết nối đến cơ sở dữ liệu.');
    }

    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $pwd = $conn->real_escape_string($_POST['password'] ?? '');

    // kiểm tra tồn tại
    $stmt = $conn->prepare("SELECT ID_ND FROM nguoidung WHERE Email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $error = 'Email đã tồn tại';
    } else {
        // Nếu muốn lưu hash: $hash = password_hash($pwd, PASSWORD_DEFAULT);
        $stmt2 = $conn->prepare("INSERT INTO nguoidung (Email, Matkhau, Vaitro) VALUES (?, ?, 'Khach Hang')");
        $stmt2->bind_param('ss', $email, $pwd);
        if ($stmt2->execute()) {
            header('Location: login.php?registered=1');
            exit;
        } else {
            $error = $stmt2->error;
        }
        $stmt2->close();
    }
    $stmt->close();
}
?>
<?php include __DIR__ . '/header.php'; ?>
<div style="padding:20px;font-family:inherit;">
<h2>Đăng ký</h2>
<?php if(isset($error)) echo '<div style="color:red">'.htmlspecialchars($error).'</div>'; ?>
<form method="post">
    <label>Email: <input type="email" required name="email"></label><br><br>
    <label>Mật khẩu: <input type="password" required name="password"></label><br><br>
    <button type="submit">Đăng ký</button>
        <label>Nhập mã xác thực:</label><br>
    <input type="text" name="captcha" required style="width:40%;padding:8px;display:inline-block;">
    <img src="php/captcha.php" alt="CAPTCHA" style="vertical-align:middle;"><br><br>
</form>
</div>
</body>
</html>