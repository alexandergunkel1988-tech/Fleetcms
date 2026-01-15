<?php
// InventarController.php
require_login(); // falls Login nötig

function inventar_index()
{
    global $pdo;

    $stmt = $pdo->query("SELECT * FROM inventar ORDER BY geraete ASC, standort ASC");
    $inventar = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require __DIR__ . '/../View/inventar_list.php'; // <== siehe View oben
}

// Optional: Einzelansicht (wenn du Details brauchst)
function inventar_show($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM inventar WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        $error = "Inventar nicht gefunden!";
        require __DIR__ . '/../View/404.php';
        exit;
    }
    require __DIR__ . '/../View/inventar_details.php';
}

// Optional: Bearbeiten (POST/GET)
function inventar_edit($id)
{
    global $pdo;
    $error = '';
    $success = '';

    $stmt = $pdo->prepare("SELECT * FROM inventar WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        $error = "Inventar nicht gefunden!";
        require __DIR__ . '/../View/404.php';
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sql = "UPDATE inventar SET 
                    geraete = :geraete,
                    seriennummer = :seriennummer,
                    ladegeraet_sn = :ladegeraet_sn,
                    bemerkung = :bemerkung,
                    standort = :standort,
                    inventarnummer = :inventarnummer,
                    eingang = :eingang
                WHERE id = :id";
        $ok = $pdo->prepare($sql)->execute([
            ':geraete' => $_POST['geraete'],
            ':seriennummer' => $_POST['seriennummer'],
            ':ladegeraet_sn' => $_POST['ladegeraet_sn'],
            ':bemerkung' => $_POST['bemerkung'],
            ':standort' => $_POST['standort'],
            ':inventarnummer' => $_POST['inventarnummer'],
            ':eingang' => $_POST['eingang'],
            ':id' => $id
        ]);
        if ($ok) {
            $success = "Inventardaten gespeichert.";
            header("Location: /inventar"); exit;
        } else {
            $error = "Fehler beim Speichern!";
        }
    }
    require __DIR__ . '/../View/inventar_edit.php';
}

function inventar_add() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO inventar (geraete, seriennummer, ladegeraet_sn, bemerkung, standort, inventarnummer, eingang)
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['geraete'] ?? '',
            $_POST['seriennummer'] ?? '',
            $_POST['ladegeraet_sn'] ?? '',
            $_POST['bemerkung'] ?? '',
            $_POST['standort'] ?? '',
            $_POST['inventarnummer'] ?? '',
            !empty($_POST['eingang']) ? $_POST['eingang'] : null
        ]);
        header('Location: /inventar'); exit;
    }
    require __DIR__ . '/../View/inventar_add.php';
}

/*
// Optional: Hinzufügen
function inventar_add()
{
    global $pdo;
    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sql = "INSERT INTO inventar (geraete, seriennummer, ladegeraet_sn, bemerkung, standort, inventarnummer, eingang)
                VALUES (:geraete, :seriennummer, :ladegeraet_sn, :bemerkung, :standort, :inventarnummer, :eingang)";
        $ok = $pdo->prepare($sql)->execute([
            ':geraete' => $_POST['geraete'],
            ':seriennummer' => $_POST['seriennummer'],
            ':ladegeraet_sn' => $_POST['ladegeraet_sn'],
            ':bemerkung' => $_POST['bemerkung'],
            ':standort' => $_POST['standort'],
            ':inventarnummer' => $_POST['inventarnummer'],
            ':eingang' => $_POST['eingang']
        ]);
        if ($ok) {
            $success = "Inventar hinzugefügt.";
            header("Location: /inventar"); exit;
        } else {
            $error = "Fehler beim Hinzufügen!";
        }
    }
    require __DIR__ . '/../View/inventar_add.php';
}
*/
  
  
  
// Optional: Löschen
function inventar_delete($id)
{
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM inventar WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: /inventar"); exit;
}
