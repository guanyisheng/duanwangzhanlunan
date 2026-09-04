<?php
session_start();
include 'config.php';

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');

$width = 100;
$height = 36;
$image = imagecreatetruecolor($width, $height);

$bg = imagecolorallocate($image, 240, 240, 250);
$fg = imagecolorallocate($image, 80, 80, 120);
$noise = imagecolorallocate($image, 180, 180, 210);

imagefilledrectangle($image, 0, 0, $width, $height, $bg);

$code = (string) random_int(1000, 9999);
$_SESSION['vcode'] = md5($code . $VERIFICATION_KEY);

for ($i = 0; $i < 6; $i++) {
    imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $noise);
}

imagestring($image, 5, 28, 10, $code, $fg);
imagepng($image);
imagedestroy($image);
