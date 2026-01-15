<?php
require '../../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Keine ID übergeben.");
}

// Daten abrufen
$stmt = $pdo->prepare("SELECT * FROM flotte WHERE id = ?");
$stmt->execute([$id]);
$fahrzeug = $stmt->fetch();

if (!$fahrzeug) {
    die("Fahrzeug nicht gefunden.");
}

// Bei Formularabsendung aktualisieren
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fahrzeugtyp = $_POST['fahrzeugtyp'];
    $kennzeichen = $_POST['kennzeichen'];
    $kmstand = $_POST['fz_km'];
    $fahrer = $_POST['fahrer'];
    $tuev = $_POST['fz_hu'];
    $bemerkungen = $_POST['bemerkungen'];

    $update = $pdo->prepare("UPDATE flotte SET fahrzeugtyp = ?, kennzeichen = ?, fahrer = ?, fz_hu = ?, bemerkungen = ?, fz_km = ? WHERE id = ?");
    $update->execute([$fahrzeugtyp, $kennzeichen, $fahrer, $tuev, $bemerkungen, $kmstand, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Fahrzeug bearbeiten</title>
</head>
<body>

<h2>Fahrzeug bearbeiten</h2>

<form method="post">
    <label>Fahrzeugtyp:<br>
        <input type="text" name="fahrzeugtyp" value="<?= htmlspecialchars($fahrzeug['fahrzeugtyp']) ?>">
    </label><br><br>

    <label>Kennzeichen:<br>
        <input type="text" name="kennzeichen" value="<?= htmlspecialchars($fahrzeug['kennzeichen']) ?>" required>
    </label><br><br>

    <label>Fahrer:<br>
        <input type="text" name="fahrer" value="<?= htmlspecialchars($fahrzeug['fahrer']) ?>">
    </label><br><br>

    <label>TÜV bis (YYYY-MM-DD):<br>
        <input type="date" name="fz_hu" value="<?= htmlspecialchars($fahrzeug['fz_hu']) ?>" required>
    </label><br><br>
	
    <label>Kilometer Stand:<br>
        <input type="text" name="fz_km" value="<?= htmlspecialchars($fahrzeug['fz_km']) ?>">
    </label><br><br>

    <label>Bemerkungen:<br>
        <textarea name="bemerkungen" rows="5" cols="40"><?= htmlspecialchars($fahrzeug['bemerkungen']) ?></textarea>
    </label><br><br>

    <button type="submit">Speichern</button>
    <a href="index.php">Zurück</a>
</form>

</body>
</html>
