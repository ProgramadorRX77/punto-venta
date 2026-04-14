<?php
$dir = __DIR__ . '/assets/img/';
if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}

$file = $dir . 'no-image.png';

if (!file_exists($file)) {
    $width = 200;
    $height = 150;
    $image = imagecreatetruecolor($width, $height);

    $bg = imagecolorallocate($image, 241, 245, 249);
    $textColor = imagecolorallocate($image, 100, 116, 139);

    imagefill($image, 0, 0, $bg);

    $text = "Sin Imagen";
    $fontSize = 5;
    $textWidth = imagefontwidth($fontSize) * strlen($text);
    $x = ($width - $textWidth) / 2;
    $y = ($height - imagefontheight($fontSize)) / 2;

    imagestring($image, $fontSize, $x, $y, $text, $textColor);

    imagepng($image, $file);
    imagedestroy($image);

    echo "✅ Imagen por defecto creada: $file<br>";
    echo "<img src='/practicas/ferreteria/assets/img/no-image.png'>";
} else {
    echo "✅ La imagen por defecto ya existe";
}
