<?php
// php/login.php
include_once __DIR__ . '/connect.php';

// Debug nhanh (bỏ comment nếu cần)
// if (!isset($conn)) { die('No $conn'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // bảo đảm $conn tồn tại
    if (!isset($conn) || $conn === null) {
        die('Lỗi: không thể kết nối đến cơ sở dữ liệu.');
    }

    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $pwd = $_POST['password'] ?? '';

    // Sử dụng prepared statement để an toàn hơn (nếu muốn)
    $stmt = $conn->prepare("SELECT ID_ND, Email, Matkhau, Vaitro FROM nguoidung WHERE Email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $u = $res->fetch_assoc();
        // NOTE: DB gốc dùng mật khẩu plaintext. Nếu bạn đã hash, dùng password_verify.
        if ($pwd === $u['Matkhau']) {
            $_SESSION['user'] = [
                'id' => $u['ID_ND'],
                'email' => $u['Email'],
                'vaitro' => $u['Vaitro']
            ];
            header('Location: /nha_hang_lau_v3/index.php');
            exit;
        } else {
            $error = 'Sai mật khẩu';
        }
    } else {
        $error = 'Không tìm thấy tài khoản';
    }

    $stmt->close();
}
?>
<?php include __DIR__ . '/header.php'; ?>
<div style="padding:20px;font-family:inherit;">
<h2>Đăng nhập</h2>
<?php if(isset($_GET['registered'])) echo "<div style='color:green'>Đăng ký thành công. Vui lòng đăng nhập.</div>"; ?>
<?php if(isset($error)) echo "<div style='color:red'>".htmlspecialchars($error)."</div>"; ?>
<form method="post">
    <label>Email: <input type="email" required name="email"></label><br><br>
    <label>Mật khẩu: <input type="password" required name="password"></label><br><br>
    <button type="submit">Đăng nhập</button>
</form>
</div>
</body>
</html>