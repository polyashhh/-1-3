<?php
session_start();
$chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
$length = rand(5, 6);
$captcha_text = '';
for ($i = 0; $i < $length; $i++) {
    $captcha_text .= $chars[rand(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $captcha_text;
$image = imagecreatefromjpeg('noise.jpg');
$color = imagecolorallocate($image, 0, 0, 0);
$font = '/Users/poopev/Desktop/Язык программирования PHP/КТ2/Arial Black.ttf';
$x = 20; 
for ($i = 0; $i < strlen($captcha_text); $i++) {
    $size = rand(18, 30); 
    $angle = rand(-10, 10);
    if (is_numeric($font)) {
        $y = 35;
        imagestring($image, $font, $x, $y, $captcha_text[$i], $color);
        $x += 20;
    } else {
        $y = 40;
        imagettftext($image, $size, $angle, $x, $y, $color, $font, $captcha_text[$i]);
        $x += 40;
    }
}
header('Content-Type: image/jpeg');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

imagejpeg($image);
imagedestroy($image);
exit();
?>