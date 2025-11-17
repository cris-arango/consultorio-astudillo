<?php
session_start();

if (!extension_loaded('gd')) {
    die("GD no está habilitado");
}

$a = rand(1, 9);
$b = rand(1, 9);
$res = $a + $b;
$_SESSION['captcha'] = $res;

$img = imagecreatetruecolor(120, 50);
$bg = imagecolorallocate($img, 255, 255, 255);
$text = imagecolorallocate($img, 0, 0, 0);
$noise = imagecolorallocate($img, 200, 200, 200);

imagefilledrectangle($img, 0, 0, 120, 50, $bg);
for ($i = 0; $i < 6; $i++) {
    imageline($img, rand(0,120), rand(0,50), rand(0,120), rand(0,50), $noise);
}
imagestring($img, 5, 25, 18, "$a + $b = ?", $text);

header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
?>