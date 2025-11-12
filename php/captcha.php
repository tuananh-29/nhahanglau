<?php
session_start();

// Tắt hiển thị lỗi để tránh làm hỏng ảnh
ini_set('display_errors', 0);

// Header để không cache
header('Content-Type: image/png');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Tạo mã CAPTCHA (loại bỏ các ký tự dễ nhầm lẫn)
$code = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 5);
$_SESSION['captcha_code'] = $code;

// Tạo ảnh
$width = 150;
$height = 50;
$img = imagecreatetruecolor($width, $height);

// Màu sắc
$bg = imagecolorallocate($img, 255, 255, 255); // Nền trắng
$text_color = imagecolorallocate($img, 0, 100, 0); // Chữ xanh đậm
$noise_color = imagecolorallocate($img, 200, 200, 200); // Màu nhiễu
$line_color = imagecolorallocate($img, 150, 150, 150); // Đường kẻ

// Vẽ nền
imagefilledrectangle($img, 0, 0, $width, $height, $bg);

// Thêm nhiễu (điểm ảnh ngẫu nhiên)
for ($i = 0; $i < 200; $i++) {
    imagesetpixel($img, rand(0, $width), rand(0, $height), $noise_color);
}

// Thêm đường kẻ ngẫu nhiên
for ($i = 0; $i < 5; $i++) {
    imageline($img, 
        rand(0, $width), rand(0, $height),
        rand(0, $width), rand(0, $height),
        $line_color
    );
}

// Vẽ chữ (căn giữa với font lớn hơn)
$font_size = 5;
$text_width = imagefontwidth($font_size) * strlen($code);
$text_height = imagefontheight($font_size);
$x = ($width - $text_width) / 2;
$y = ($height - $text_height) / 2;

imagestring($img, $font_size, $x, $y, $code, $text_color);

// Thêm border
imagerectangle($img, 0, 0, $width-1, $height-1, $line_color);

// Output ảnh
imagepng($img);
imagedestroy($img);
exit;
?>
