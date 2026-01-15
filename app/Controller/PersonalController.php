<?php
require_once __DIR__ . '/../../config/db.php';
//require_login();

function personal_list() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM personal ORDER BY nachname, vorname");
    $personal = $stmt->fetchAll();
    require __DIR__ . '/../View/personal/personal_list.php';
}

function personal_show($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM personal WHERE id=?");
    $stmt->execute([$id]);
    $personal = $stmt->fetch();

    $notizen = $pdo->prepare("SELECT * FROM personal_notizen WHERE personal_id=? ORDER BY erstellt_am DESC");
    $notizen->execute([$id]);
    $notizen = $notizen->fetchAll();

    $dokumente = $pdo->prepare("SELECT * FROM personal_dokumente WHERE personal_id=? ORDER BY erstellt_am DESC");
    $dokumente->execute([$id]);
    $dokumente = $dokumente->fetchAll();

    require __DIR__ . '/../View/personal/personal_show.php';
}

function personal_add_form() {
    require __DIR__ . '/../View/personal/personal_add.php';
}

function personal_create() {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO personal 
        (vorname, nachname, geburtsdatum, abteilung, position, eintrittsdatum, austrittsdatum) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['vorname'], $_POST['nachname'], $_POST['geburtsdatum'],
        $_POST['abteilung'], $_POST['position'],
        $_POST['eintrittsdatum'], !empty($_POST['austrittsdatum']) ? $_POST['austrittsdatum'] : null
    ]);
    header("Location: /personal");
}

function personal_edit_form($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM personal WHERE id=?");
    $stmt->execute([$id]);
    $personal = $stmt->fetch();
    require __DIR__ . '/../View/personal/personal_edit.php';
}

function personal_update($id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE personal SET 
        vorname=?, nachname=?, geburtsdatum=?, adress=?, hsnr=?, plz=?, ort=?, abteilung=?, position=?, 
        eintrittsdatum=?, austrittsdatum=? WHERE id=?");
    $stmt->execute([
        $_POST['vorname'], $_POST['nachname'], $_POST['geburtsdatum'], $_POST['adress'], $_POST['hsnr'], $_POST['plz'], $_POST['ort'],
        $_POST['abteilung'], $_POST['position'],
        $_POST['eintrittsdatum'], !empty($_POST['austrittsdatum']) ? $_POST['austrittsdatum'] : null,
        $id
    ]);
    header("Location: /personal/show/$id");
}

function personal_upload_dokument($id) {
    global $pdo;

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['dokument'])) {
        $titel = trim($_POST['titel']);
        $file  = $_FILES['dokument'];

        if ($file['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf','jpg','jpeg','png','doc','docx'];

            if (in_array($ext, $allowed)) {
                $newName = uniqid('dok_').".".$ext;
                $uploadDir = __DIR__."/../../public/uploads/personal/".$id;

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                move_uploaded_file($file['tmp_name'], $uploadDir.$newName);

                $stmt = $pdo->prepare("
                    INSERT INTO personal_dokumente (personal_id, titel, dateiname) 
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$id, $titel, $newName]);

                header("Location: /personal/show/$id");
                exit;
            } else {
                echo "Ungültiges Dateiformat!";
            }
        } else {
            echo "Fehler beim Upload!";
        }
    }
}

function personal_delete($id) {
    global $pdo;
    $pdo->prepare("DELETE FROM personal WHERE id=?")->execute([$id]);
    header("Location: /personal");
}
?>
