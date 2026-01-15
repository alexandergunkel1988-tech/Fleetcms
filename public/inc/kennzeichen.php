<?php
header("Content-Type: image/png");

$kennzeichen = $_GET['text'] ?? 'B-AB 1234';
$kennzeichen = strtoupper(trim($kennzeichen));

// Parameter
$width = 460;
$height = 110;
$radius = 20; // Eckenradius

$image = imagecreatetruecolor($width, $height);

// Farben
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
$blue = imagecolorallocate($image, 0, 51, 153);
$yellow = imagecolorallocate($image, 255, 204, 0);

// Schriftart (achte auf Pfad zu .ttf)
$font = __DIR__ . '/feregular.ttf'; // z. B. von GitHub (freie FE-Schrift)

// Hintergrund transparent
imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
imagesavealpha($image, true);

// Zeichne abgerundetes weißes Rechteck mit schwarzem Rand
imagefilledrectangle($image, $radius, 0, $width - $radius, $height, $white);
imagefilledrectangle($image, 0, $radius, $width, $height - $radius, $white);

// Rundungen
imagefilledellipse($image, $radius, $radius, $radius * 2, $radius * 2, $white);
imagefilledellipse($image, $width - $radius, $radius, $radius * 2, $radius * 2, $white);
imagefilledellipse($image, $radius, $height - $radius, $radius * 2, $radius * 2, $white);
imagefilledellipse($image, $width - $radius, $height - $radius, $radius * 2, $radius * 2, $white);

// Rand zeichnen
$thickness = 4;
imagesetthickness($image, $thickness);
imagearc($image, $radius, $radius, $radius * 2, $radius * 2, 180, 270, $black);
imagearc($image, $width - $radius, $radius, $radius * 2, $radius * 2, 270, 360, $black);
imagearc($image, $radius, $height - $radius, $radius * 2, $radius * 2, 90, 180, $black);
imagearc($image, $width - $radius, $height - $radius, $radius * 2, $radius * 2, 0, 90, $black);
imageline($image, $radius, 0, $width - $radius, 0, $black);
imageline($image, $radius, $height - 1, $width - $radius, $height - 1, $black);
imageline($image, 0, $radius, 0, $height - $radius, $black);
imageline($image, $width - 1, $radius, $width - 1, $height - $radius, $black);

// EU-Balken links
imagefilledrectangle($image, 0, 0, 70, $height, $blue);

// Sternkreis (einfach)
imagettftext($image, 18, 0, 20, 35, $yellow, $font, "●");
imagettftext($image, 18, 0, 20, 80, $white, $font, "D");

// Kennzeichentext
imagettftext($image, 46, 0, 90, 75, $black, $font, $kennzeichen);

// Ausgabe
imagepng($image);
imagedestroy($image);
