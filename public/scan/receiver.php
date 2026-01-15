<?php
session_start();
include("../../config/db.php");

// Logfunktion
function log_event($pdo, $table, $record_id, $event_type, $details = null, $user_id = null) {
    $sql = "INSERT INTO eventlog (table_name, record_id, user_id, event_type, event_time, details)
            VALUES (?, ?, ?, ?, NOW(), ?)";
    $pdo->prepare($sql)->execute([
        $table,
        $record_id,
        $user_id,
        $event_type,
        $details
    ]);
}

// Header setzen
header('Content-Type: text/plain; charset=utf-8');

// Eingaben holen und validieren
$qr_code = $_POST['qr_code'] ?? '';
$fz_km = $_POST['fz_km'] ?? '';

// Eingaben prüfen
if (!$qr_code) {
    http_response_code(400);
    echo "Kein QR-Code übergeben.";
    exit;
}

if (!is_numeric($fz_km) || (int)$fz_km < 0) {
    http_response_code(400);
    echo "Ungültiger Kilometerstand.";
    exit;
}

// Vorher alte Werte holen (optional für Logging)
$stmt_old = $pdo->prepare("SELECT * FROM flotte WHERE fz_qr_code = ?");
$stmt_old->execute([$qr_code]);
$oldData = $stmt_old->fetch(PDO::FETCH_ASSOC);

if (!$oldData) {
    http_response_code(404);
    echo "Kein Fahrzeug mit dem QR-Code gefunden.";
    exit;
}

if ($fz_km < (int)$oldData['fz_km']) {
    echo "Neuer Kilometerstand darf nicht kleiner als der alte sein!";
    exit;
}

$fz_km = (int)$fz_km;
$fz_km_datum = date('Y-m-d');

// Update durchführen
$sql = "UPDATE flotte SET fz_km = :fz_km, fz_km_datum = :fz_km_datum WHERE fz_qr_code = :qr_code";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':fz_km', $fz_km, PDO::PARAM_INT);
$stmt->bindParam(':fz_km_datum', $fz_km_datum, PDO::PARAM_STR);
$stmt->bindParam(':qr_code', $qr_code, PDO::PARAM_STR);

if ($stmt->execute()) {
    if ($stmt->rowCount() > 0) {
        // Logging: alter und neuer Wert
        $altwert = $oldData['fz_km'] ?? '(unbekannt)';
        $neuwert = $fz_km;
        $details = "{\"fz_km\":{\"alt\":\"".$altwert."\",\"neu\":\"".$neuwert."\"}}";
        log_event($pdo, 'flotte', $oldData['id'], 'UPDATE', $details, "3");
        
        echo "Kilometerstand erfolgreich aktualisiert.";
    } else {
        echo "Kein Fahrzeug mit dem QR-Code gefunden oder Wert identisch.";
    }
} else {
    http_response_code(500);
    echo "Fehler beim Aktualisieren.";
}
