<?php
require "/home/users/agunkel/www/sdl.nxt-online.de/config/db.php";

// Heutiges Datum + Vorwarnzeit (z.B. 30 Tage vorher)
$heute = date('Y-m-d');
$warnDatum = date('Y-m-d', strtotime('+30 days'));

// Abfrage auf Termine
$sql = "
    SELECT id, kennzeichen, fz_hu, fz_uvv, last_service
    FROM flotte
    WHERE 
        (fz_hu IS NOT NULL AND fz_hu <= :warnDatum)
        OR (fz_uvv IS NOT NULL AND fz_uvv <= :warnDatum)
        OR (last_service IS NOT NULL AND last_service <= :warnDatum)
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':warnDatum' => $warnDatum]);
$termine = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($termine) > 0) {
    $msg = "Fahrzeugtermine in den nächsten 30 Tagen:\n\n";
    foreach ($termine as $fz) {
        $msg .= "Fahrzeug: {$fz['kennzeichen']}\n";
        if (!empty($fz['fz_hu']) && $fz['fz_hu'] <= $warnDatum) {
            $msg .= "  - TÜV fällig am {$fz['fz_hu']}\n";
        }
        if (!empty($fz['fz_uvv']) && $fz['fz_uvv'] <= $warnDatum) {
            $msg .= "  - UVV-Prüfung fällig am {$fz['fz_uvv']}\n";
        }
        if (!empty($fz['last_service']) && $fz['last_service'] <= $warnDatum) {
            $msg .= "  - Letzter Service am {$fz['last_service']}\n";
        }
        $msg .= "\n";
    }
	echo $msg;
}