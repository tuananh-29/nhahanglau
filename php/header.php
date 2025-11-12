<?php
include_once __DIR__ . '/connect.php';
function is_logged_in(){ return isset($_SESSION['user']); }
?>
<!-- rest of header HTML/CSS/JS -->

<style>
/* ==== HEADER STYLE ==== */
.topbar {
  background:#b22222;
  color:white;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:10px 20px;
  font-family:"Segoe UI",sans-serif;
}

.topbar .logo {
  font-size:1.3rem;
  font-weight:bold;
  cursor:pointer;
}

.topbar nav a {
  color:white;
  text-decoration:none;
  margin-left:20px;
  transition:.2s;
}
.topbar nav a:hover { text-decoration:underline; }

.user-box {
  position:relative;
}

.user-box button {
  background:#ff6347;
  color:white;
  border:none;
  padding:6px 12px;
  border-radius:4px;
  cursor:pointer;
  font-weight:600;
}
.user-box button:hover {
  background:#ff4500;
}

/* ==== POPUP FORM ==== */
#authPopup {
  display:none;
  position:absolute;
  right:0;
  top:120%;
  background:white;
  color:#222;
  box-shadow:0 4px 12px rgba(0,0,0,0.2);
  border-radius:8px;
  padding:16px;
  width:260px;
  z-index:1000;
}

#authPopup h3 { margin-bottom:8px; text-align:center; }
#authPopup input {
  width:100%;
  padding:8px;
  margin:6px 0;
  border:1px solid #ccc;
  border-radius:4px;
}
#authPopup .btn {
  width:100%;
  margin-top:8px;
  background:#b22222;
  color:white;
  border:none;
  padding:8px;
  border-radius:4px;
  cursor:pointer;
}
#authPopup .btn:hover { background:#8b1a1a; }

.switch-link {
  color:#b22222;
  cursor:pointer;
  font-size:0.9rem;
  text-align:center;
  display:block;
  margin-top:5px;
}
</style>

<div class="topbar">
  <div class="logo" onclick="window.location.href='index.php'">🍲 Lẩu Nổi Tiếng</div>
  <nav>
    <a href="/index.php">Trang Chủ</a>
    <a href="/booking.php">Đặt Bàn</a>
    <a href="/menu.php">Gọi Món</a>
    <a href="/billing.php">Hóa Đơn</a>
    <a href="/search.php">Tìm Kiếm</a>
  </nav>

  <div class="user-box">
  <?php if(is_logged_in()): ?>
      Xin chào, <b><?= htmlspecialchars($_SESSION['user']['email']) ?></b>
      | <a href="/php/profile.php" style="color:#fff;text-decoration:underline;">Thông tin</a>
      | <a href="/php/logout.php" style="color:#fff;text-decoration:underline;">Đăng xuất</a>
  <?php else: ?>
      <button onclick="toggleAuth()">Đăng nhập / Đăng ký</button>

      <div id="authPopup">
          <form id="loginForm" method="post" action="/php/login.php">
              <h3>Đăng nhập</h3>
              <input type="email" name="email" placeholder="Email" required>
              <input type="password" name="password" placeholder="Mật khẩu" required>
              <button class="btn" type="submit">Đăng nhập</button>
              <span class="switch-link" onclick="switchForm('register')">Chưa có tài khoản?</span>
          </form>

          <form id="registerForm" method="post" action="/php/register.php" style="display:none;">
              <h3>Đăng ký</h3>
              <input type="email" name="email" placeholder="Email" required>
              <input type="password" name="password" placeholder="Mật khẩu" required>
              <button class="btn" type="submit">Đăng ký</button>
              <span class="switch-link" onclick="switchForm('login')">Đã có tài khoản?</span>
          </form>
      </div>
  <?php endif; ?>
  </div>
</div>

<script>
function toggleAuth(){
  const pop = document.getElementById('authPopup');
  pop.style.display = (pop.style.display==='block')?'none':'block';
}
function switchForm(to){
  document.getElementById('loginForm').style.display = (to==='login')?'block':'none';
  document.getElementById('registerForm').style.display = (to==='register')?'block':'none';
}
document.addEventListener('click',(e)=>{
  const pop = document.getElementById('authPopup');
  const btn = e.target.closest('.user-box button');
  if(!btn && !e.target.closest('#authPopup') && pop) pop.style.display='none';
});
</script>
