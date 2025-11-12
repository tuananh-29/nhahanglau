<?php
// Simple CAPTCHA image generator
// Starts session and stores code in session under a stable key used by verification.
session_start();

$code = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 5);
// Store under both names for backward compatibility
$_SESSION['captcha'] = $code;
$_SESSION['captcha_text'] = $code;

// Prevent caching so the browser always requests a fresh image
header('Content-Type: image/png');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$im = imagecreatetruecolor(100, 34);
$bg = imagecolorallocate($im, 240, 240, 240);
$textcolor = imagecolorallocate($im, 156, 32, 32);
imagefilledrectangle($im, 0, 0, 100, 34, $bg);
imagestring($im, 5, 14, 8, $code, $textcolor);
imagepng($im);
imagedestroy($im);