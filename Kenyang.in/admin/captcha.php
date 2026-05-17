<?php
session_start();
$code = rand(10000, 99999);
$_SESSION['captcha_code'] = $code;
$layer = imagecreatetruecolor(70, 30);
$bg = imagecolorallocate($layer, 255, 255, 255);
imagefill($layer, 0, 0, $bg);
$text_color = imagecolorallocate($layer, 0, 0, 0);
imagestring($layer, 5, 10, 7, $code, $text_color);
header("Content-type: image/jpeg");
imagejpeg($layer);
?>