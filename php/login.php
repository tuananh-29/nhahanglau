<?php
include_once __DIR__ . '/connect.php';
include_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $pwd = $_POST['password'] ?? '';
    $captcha_input = $_POST['captcha'] ?? '';

    if (!captcha_verify($captcha_input)) {
        $error = 'Captcha không đúng.';
    } else {
        $stmt = $conn->prepare('SELECT id, email, password FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) {
            $u = $res->fetch_assoc();
            if (password_verify($pwd, $u['password'])) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['user'] = ['id' => $u['id'], 'email' => $u['email']];
                if (!empty($_SESSION['redirect_after_login'])) {
                    $goto = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header('Location: ' . $goto);
                    exit();
                } else {
                    header('Location:/index.php');
                    exit();
                }
            } else $error = 'Sai mật khẩu.';
        } else $error = 'Không tìm thấy tài khoản.';
    }
}

// Debug nhanh (bỏ comment nếu cần)
// if (!isset($conn)) { die('No $conn'); }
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
        <label>Nhập mã xác thực:</label><br>
    <input type="text" name="captcha" required style="width:40%;padding:8px;display:inline-block;">
    <img src="php/captcha.php" alt="CAPTCHA Image" style="vertical-align:middle;"><br><br>
</form>
</div>
</body>
</html>