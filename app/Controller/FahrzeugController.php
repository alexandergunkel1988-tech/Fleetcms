<?php
require_login();

function fahrzeug_index() {
    require __DIR__ . '/../../config/db.php'; // DB-Verbindung

    // Fahrzeugarten-Labels:
    $art_label = [
        'A' => 'Autos',
        'L' => 'Lager',
        'H' => 'Anhänger',
        'T' => 'Trecker',
        'G' => 'Grünpflege',
        'W' => 'Werkstattwagen'
    ];
    $selected_art = $_GET['art'] ?? 'L';
    $allowed_arten = array_keys($art_label);
    if (!in_array($selected_art, $allowed_arten)) $selected_art = 'A';

    $stmt = $pdo->prepare("SELECT * FROM flotte WHERE fahrzeugart = ? ORDER BY id ASC");
    $stmt->execute([$selected_art]);
    $fahrzeuge = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $title = "Fahrzeuge";
	foreach ($fahrzeuge as &$fz) {
		$tuevDatum = strtotime($fz['fz_hu']);
		$heute = strtotime(date('Y-m-d'));
		$in2Monaten = strtotime('+2 months', $heute);

		if (!$tuevDatum) {
			$fz['tuev_farbe'] = '#888'; // unbekannt
		} elseif ($tuevDatum < $heute) {
			$fz['tuev_farbe'] = '#FF0000'; // Rot – abgelaufen
		} elseif ($tuevDatum <= $in2Monaten) {
			$fz['tuev_farbe'] = '#ff9900'; // Orange – bald fällig
		} else {
			$fz['tuev_farbe'] = '#15830a'; // Grün – alles ok
		}
	}
	unset($fz); // Wichtig!


    require __DIR__ . '/../View/fahrzeug_view.php';
}
	
function fahrzeug_details_show($id) {
    global $pdo;
	require __DIR__ . '/../Model/Fahrzeug.php'; // Modelle für Fahrzeuge
	
    $fahrzeug = fahrzeug_findById($pdo, $id);
    if (!$fahrzeug) {
        $error = "Fahrzeug nicht gefunden!";
        require __DIR__ . '/../View/fahrzeug_details.php';
        exit;
    }
	
    // Zusätzliche Daten für die View holen:
    $bilder = getAllImages("uploads/kfz/$id/zustand/");
    $wartungen = fahrzeug_getWartungen($pdo, $id);
    $fahrerHistory = fahrzeug_getFahrerHistory($pdo, $id);
    //$werkstaetten = fahrzeug_getWerkstaetten($pdo);
	$werkstaetten = $pdo->query("SELECT werkstatt_id, werkstatt_name FROM werkstatt ORDER BY werkstatt_name")->fetchAll(PDO::FETCH_ASSOC);

	// Hole die Eventlogs zu diesem Fahrzeug
	$stmt = $pdo->prepare("SELECT e.*, u.username 
						   FROM eventlog e 
						   LEFT JOIN users u ON e.user_id = u.id 
						   WHERE e.table_name = 'flotte' AND e.record_id = ? 
						   ORDER BY e.event_time DESC");
	$stmt->execute([$id]);
	$eventlogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require __DIR__ . '/../View/fahrzeug_details.php';
}

function fahrzeug_edit_show($id) {
    global $pdo; // Für die PDO-Variable
    $error = '';
    $success = '';
    $fahrzeug = false;
	
    if (!is_numeric($id)) {
        $error = "Ungültige Fahrzeug-ID!";
        return compact('error', 'success', 'fahrzeug');
    }
	
    // Vorher alte Werte holen:
    $stmt_old = $pdo->prepare("SELECT * FROM flotte WHERE id = ?");
    $stmt_old->execute([$id]);
    $oldData = $stmt_old->fetch(PDO::FETCH_ASSOC);

	// Default: Datum bleibt wie es ist (alter Wert)
    $fz_km_datum = $oldData['fz_km_datum'];

    // Prüfen ob Kilometerstand geändert wurde
    if (
        isset($_POST['fz_km']) && 
        $_POST['fz_km'] !== '' && 
        $_POST['fz_km'] != $oldData['fz_km']
    ) {
        $fz_km_datum = date('Y-m-d');
    }
	
    // Bearbeiten/Update
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sql = "UPDATE flotte SET
            kennzeichen = :kennzeichen,
            fahrer = :fahrer,
            fahrzeugart = :fahrzeugart,
            fahrzeugtyp = :fahrzeugtyp,
            vin = :vin,
            fuel_type = :fuel_type,
            last_service = :last_service,
            fz_km = :fz_km,
			fz_km_datum = :fz_km_datum,
            fz_hu = :fz_hu,
            fz_uvv = :fz_uvv,
            fz_vk = :fz_vk,
            fz_wd = :fz_wd,
            fz_ww = :fz_ww,
            fz_pu = :fz_pu,
            fz_tankkarte = :fz_tankkarte,
            fz_tk_pin = :fz_tk_pin,
            fz_radio_code = :fz_radio_code,
            bemerkungen = :bemerkungen,
            fz_qr_code = :fz_qr_code
        WHERE id = :id";

		// UPDATE
        $ok = $pdo->prepare($sql)->execute([
            ':kennzeichen'   => $_POST['kennzeichen'],
            ':fahrer'        => $_POST['fahrer'],
            ':fahrzeugart'   => $_POST['fahrzeugart'],
            ':fahrzeugtyp'   => $_POST['fahrzeugtyp'],
            ':vin'           => $_POST['vin'],
            ':fuel_type'     => $_POST['fuel_type'],
            ':last_service'  => $_POST['last_service'],
            ':fz_km'         => $_POST['fz_km'],
            ':fz_km_datum'   => $fz_km_datum,
            ':fz_hu'         => $_POST['fz_hu'],
            ':fz_uvv'        => $_POST['fz_uvv'],
            ':fz_vk'         => $_POST['fz_vk'],
            ':fz_wd'         => $_POST['fz_wd'],
            ':fz_ww'         => $_POST['fz_ww'],
            ':fz_pu'         => $_POST['fz_pu'],
            ':fz_tankkarte'  => $_POST['fz_tankkarte'],
            ':fz_tk_pin'     => $_POST['fz_tk_pin'],
            ':fz_radio_code' => $_POST['fz_radio_code'],
            ':bemerkungen'   => $_POST['bemerkungen'],
            ':fz_qr_code'    => $_POST['fz_qr_code'],
            ':id'            => $id
        ]);

		// Nachher: Logging
		if ($ok) {
			// Unterschiede feststellen (optional):
			$changes = [];
			foreach ($_POST as $key => $val) {
				if (isset($oldData[$key]) && $oldData[$key] != $val) {
					$changes[$key] = ['alt' => $oldData[$key], 'neu' => $val];
				}
			}
			log_event($pdo, 'flotte', $id, 'UPDATE',
				!empty($changes) ? json_encode($changes, JSON_UNESCAPED_UNICODE) : null
			);
			$success = "Fahrzeugdaten erfolgreich gespeichert.";
		} else {
			$error = "Fehler beim Speichern!";
		}
    }

    // Fahrzeugdaten laden (immer)
    $stmt = $pdo->prepare("SELECT * FROM flotte WHERE id = ?");
    $stmt->execute([$id]);
    $fahrzeug = $stmt->fetch();

    if (!$fahrzeug) {
        $error = "Fahrzeug nicht gefunden!";
    }
	require __DIR__ . '/../View/fahrzeug_edit.php';
    return compact('error', 'success', 'fahrzeug');
}

function fahrzeug_werkstattbesuch_save($fahrzeug_id) {
    global $pdo;
    // Optionale: Authentifizierung prüfen!

    // Validierung (Optional!):
    if (empty($_POST['werkstatt_id']) || empty($_POST['werkstatt_datum'])) {
        // Fehler behandeln, z.B. Fehlerseite anzeigen oder zurückleiten
        header("Location: /fahrzeug/show/$fahrzeug_id?error=1");
        exit;
    }

    $sql = "INSERT INTO wartung (fahrzeug_id, werkstatt_id, wartungs_datum, wartungsart, kilometerstand, beschreibung)
            VALUES (:fahrzeug_id, :werkstatt_id, :datum, :besuchsart, :kilometerstand, :bemerkung)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':fahrzeug_id'   => $fahrzeug_id,
        ':werkstatt_id'  => $_POST['werkstatt_id'],
        ':datum'         => $_POST['werkstatt_datum'],
        ':besuchsart'    => $_POST['besuchsart'] ?? '',
        ':kilometerstand'=> $_POST['kilometerstand'] ?? null,
        ':bemerkung'     => $_POST['beschreibung'] ?? '',
    ]);
    header("Location: /fahrzeug/show/$fahrzeug_id");
    exit;
}

function fahrzeug_fahrerwechsel_save(int $fahrzeug_id) {
    global $pdo;

    // Basis-Validierung
    $dr_datum     = trim($_POST['dr_datum'] ?? '');
    $dr_name      = trim($_POST['dr_name'] ?? '');
    $dr_kmstand   = isset($_POST['dr_kmstand']) ? (int)$_POST['dr_kmstand'] : null;
    $dr_bemerkung = trim($_POST['dr_bemerkung'] ?? '');

    if ($fahrzeug_id <= 0 || $dr_name === '' || $dr_datum === '' || $dr_kmstand === null) {
        header("Location: /fahrzeug/show/{$fahrzeug_id}?error=missing_fields");
        exit;
    }

    // Fahrzeug laden (für Plausibilitätscheck & Eventlog)
    $stmt = $pdo->prepare("SELECT id, fahrer, fz_km FROM flotte WHERE id = ?");
    $stmt->execute([$fahrzeug_id]);
    $old = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$old) {
        header("Location: /fahrzeug/show/{$fahrzeug_id}?error=not_found");
        exit;
    }

    // (Optional) einfache Plausibilität: neuer KM ≥ alter KM
    if (is_numeric($old['fz_km']) && $dr_kmstand < (int)$old['fz_km']) {
        header("Location: /fahrzeug/show/{$fahrzeug_id}?error=km_lower_than_current");
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1) in driver_history eintragen
        $ins = $pdo->prepare("
            INSERT INTO driver_history (dr_kfz_id, dr_datum, dr_name, dr_kmstand, dr_bemerkung)
            VALUES (:kfz, :datum, :name, :km, :bem)
        ");
        $ins->execute([
            ':kfz'  => $fahrzeug_id,
            ':datum'=> $dr_datum,             // HTML date -> Y-m-d
            ':name' => $dr_name,
            ':km'   => $dr_kmstand,
            ':bem'  => $dr_bemerkung ?: null,
        ]);

        // 2) Fahrer und KM im Fahrzeug aktualisieren (+ Datum, wann KM erfasst)
        $upd = $pdo->prepare("
            UPDATE flotte
               SET fahrer = :fahrer,
                   fz_km = :km,
                   fz_km_datum = :km_datum
             WHERE id = :id
        ");
        $upd->execute([
            ':fahrer'   => $dr_name,
            ':km'       => $dr_kmstand,
            ':km_datum' => $dr_datum,        // oder date('Y-m-d') falls gewünscht
            ':id'       => $fahrzeug_id,
        ]);

        // 3) Eventlog schreiben (falls deine log_event($pdo, ...) Funktion existiert)
        if (function_exists('log_event')) {
            $changes = [
                'fahrer' => ['alt' => (string)$old['fahrer'], 'neu' => $dr_name],
                'fz_km'  => ['alt' => (string)$old['fz_km'],  'neu' => (string)$dr_kmstand],
                'fz_km_datum' => ['alt' => '', 'neu' => $dr_datum],
            ];
            log_event(
                $pdo,
                'flotte',
                $fahrzeug_id,
                'FAHRERWECHSEL',
                json_encode($changes, JSON_UNESCAPED_UNICODE)
            );
        }

        $pdo->commit();
        header("Location: /fahrzeug/show/{$fahrzeug_id}?ok=fahrerwechsel_saved");
        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        // Optional: Fehler loggen
        // error_log($e->getMessage());
        header("Location: /fahrzeug/show/{$fahrzeug_id}?error=exception");
        exit;
    }
}
/*
function fahrzeug_details($id) {
	$title = "Fahrzeug-Details";
	require __DIR__.'/../View/404.php';
}
*/