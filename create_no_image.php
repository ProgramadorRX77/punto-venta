<?php
// Crear imagen por defecto
$file = __DIR__ . '/assets/img/no-image.png';
$dir = dirname($file);

if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}

$width = 200;
$height = 150;
$image = imagecreatetruecolor($width, $height);

// Colores
$bg = imagecolorallocate($image, 241, 245, 249);
$textColor = imagecolorallocate($image, 100, 116, 139);
$borderColor = imagecolorallocate($image, 226, 232, 240);

// Fondo
imagefill($image, 0, 0, $bg);

// Borde
imagerectangle($image, 0, 0, $width - 1, $height - 1, $borderColor);

// Texto
$text = "Sin Imagen";
$fontSize = 5;
$textWidth = imagefontwidth($fontSize) * strlen($text);
$textHeight = imagefontheight($fontSize);
$x = ($width - $textWidth) / 2;
$y = ($height - $textHeight) / 2;

imagestring($image, $fontSize, $x, $y, $text, $textColor);

// Guardar imagen
imagepng($image, $file);
imagedestroy($image);

echo "✅ Imagen por defecto creada en: $file<br>";
echo "<img src='/practicas/ferreteria/assets/img/no-image.png'>";
