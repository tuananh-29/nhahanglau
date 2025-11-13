<?php
session_start();
header('Content-Type: image/png');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
$code = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 5);
$_SESSION['captcha_code'] = $code;
$width = 120;
$height = 38;
$img = imagecreatetruecolor($width, $height);
$bg = imagecolorallocate($img, 255, 255, 255);
imagefilledrectangle($img, 0, 0, $width, $height, $bg);
$color = imagecolorallocate($img, 50, 50, 50);
$font = __DIR__ . '/arial.ttf';
if (file_exists($font)) {
    imagettftext($img, 18, rand(-10,10), 18, 28, $color, $font, $code);
} else {
    imagestring($img, 5, 36, 10, $code, $color);
}
for ($i=0; $i<5; $i++) {
    $lineColor = imagecolorallocate($img, rand(100,200), rand(100,200), rand(100,200));
    imageline($img, rand(0,$width), rand(0,$height), rand(0,$width), rand(0,$height), $lineColor);
}
imagepng($img);
imagedestroy($img);
?>
