<?php
// QR-Code mit Logo direkt ausgeben
require_once '../../libarys/phpqrcode/qrlib.php'; // Pfad ggf. anpassen

// --- Parameter einlesen ---
$text = isset($_GET['code']) ? $_GET['code'] : 'DEMO-CODE';
$logoFile = 'assets/img/SDL_Logo.jpg'; // Passe den Pfad zu deinem Logo an!
$qrSize = 15;    // Größe der QR-Module (Pixel)
$margin = 1;     // Rand
$ecc = 'Q';      // Fehlerkorrektur (L/M/Q/H)

// --- QR-Code als GD-Image erzeugen (im RAM) ---
ob_start();
QRcode::png($text, null, $ecc, $qrSize, $margin);
$qrImageString = ob_get_clean();
$qr = imagecreatefromstring($qrImageString);

// --- Logo laden und einfügen ---
if ($logoFile && file_exists($logoFile)) {
    $logo = imagecreatefrompng($logoFile); // PNG empfohlen
    $qrWidth = imagesx($qr);
    $qrHeight = imagesy($qr);

    // Logo maximal 26% der QR-Breite
    $logoTargetWidth = $qrWidth * 0.26;
    $logoTargetHeight = $logoTargetWidth;
    $logoWidth = imagesx($logo);
    $logoHeight = imagesy($logo);

    // Logo skalieren (erhält Transparenz)
    $logo_resized = imagecreatetruecolor($logoTargetWidth, $logoTargetHeight);
    imagealphablending($logo_resized, false);
    imagesavealpha($logo_resized, true);
    imagecopyresampled(
        $logo_resized, $logo,
        0,0,0,0,
        $logoTargetWidth, $logoTargetHeight,
        $logoWidth, $logoHeight
    );
    imagedestroy($logo);

    // Logo mittig platzieren
    $dst_x = ($qrWidth - $logoTargetWidth) / 2;
    $dst_y = ($qrHeight - $logoTargetHeight) / 2;
    imagecopy($qr, $logo_resized, $dst_x, $dst_y, 0, 0, $logoTargetWidth, $logoTargetHeight);
    imagedestroy($logo_resized);
}

// --- QR-Code mit Logo als PNG senden ---
header('Content-Type: image/png');
imagepng($qr);
imagedestroy($qr);
?>
