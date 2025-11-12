<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Bàn - Nhà Hàng Lẩu Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'php/header.php'; ?>

    <main>
        <section class="features" style="padding-top: 2rem;">
            <h2>Đặt Bàn Trực Tuyến</h2>
            <p>Hãy để chúng tôi sắp xếp chỗ ngồi tốt nhất cho bạn!</p>
            
            <form id="bookingForm" class="booking-form" method="POST" action="php/booking_handler.php">
                <div class="form-group">
                    <label for="fullname">Họ tên:</label>
                    <input type="text" id="fullname" name="fullname" required placeholder="Nhập họ tên đầy đủ">
                </div>

                <div class="form-group">
                    <label for="phone">Số điện thoại:</label>
                    <input type="text" id="phone" name="phone" required placeholder="Nhập số điện thoại">
                </div>

                <div class="form-group">
                    <label for="guests">Số người:</label>
                    <input type="number" id="guests" name="guests" required min="1" max="20" placeholder="Số người tham dự">
                </div>

                <div class="form-group">
                    <label for="datetime">Ngày & giờ:</label>
                    <input type="datetime-local" id="datetime" name="datetime" required>
                </div>

                <!-- CAPTCHA Section -->
                <div class="form-group">
                    <label>Mã xác thực:</label>
                    <div class="captcha-container">
                        <img src="php/captcha.php" alt="CAPTCHA" class="captcha-image" id="captchaImg">
                        <br>
                        <button type="button" class="refresh-btn" onclick="refreshCaptcha()">
                            🔄 Làm mới mã
                        </button>
                        <br><br>
                        <input type="text" name="captcha_code" required 
                               placeholder="Nhập mã xác thực ở trên" 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">ĐẶT BÀN NGAY</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Lẩu Nổi Tiếng. Tất cả các quyền được bảo lưu.</p>
    </footer>

    <script>
        function refreshCaptcha() {
            var img = document.getElementById('captchaImg');
            img.src = 'php/captcha.php?' + new Date().getTime();
        }

        // Tự động làm mới CAPTCHA sau 2 phút
        setTimeout(refreshCaptcha, 120000);

        // Validate form client-side
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            var phone = document.getElementById('phone').value;
            var guests = document.getElementById('guests').value;
            var datetime = document.getElementById('datetime').value;
            
            // Validate số điện thoại
            if (!/^(0|\+84)[3|5|7|8|9][0-9]{8}$/.test(phone.replace(/\s/g, ''))) {
                alert('Số điện thoại không hợp lệ!');
                e.preventDefault();
                return;
            }
            
            // Validate số người
            if (guests < 1 || guests > 20) {
                alert('Số người phải từ 1 đến 20!');
                e.preventDefault();
                return;
            }
            
            // Validate ngày giờ (không được trước thời điểm hiện tại)
            var selectedDate = new Date(datetime);
            var now = new Date();
            if (selectedDate <= now) {
                alert('Thời gian đặt bàn phải sau thời điểm hiện tại!');
                e.preventDefault();
                return;
            }
        });
    </script>
</body>
</html>