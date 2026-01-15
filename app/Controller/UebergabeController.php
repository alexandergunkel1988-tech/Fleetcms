<?php
require_once __DIR__.'/../../config/db.php';
require_login();

function uebergabe_form_show($fahrzeug_id = null) {
    global $pdo;

    $fahrzeug = null;
    if ($fahrzeug_id) {
        $stmt = $pdo->prepare("SELECT * FROM flotte WHERE id = ?");
        $stmt->execute([$fahrzeug_id]);
        $fahrzeug = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $title = "Fahrzeugübergabe – Formular";
    require __DIR__.'/../View/uebergabe_form.php';
}

function uebergabe_save() {
    global $pdo;

    // Minimalvalidierung
    $fahrzeug_id = (int)($_POST['fahrzeug_id'] ?? 0);
    $kennz = trim($_POST['kennzeichen'] ?? '');
    $von   = trim($_POST['von_name'] ?? '');
    $an    = trim($_POST['an_name'] ?? '');
    $datum = $_POST['datum'] ?? date('Y-m-d');

    if (!$fahrzeug_id || !$kennz || !$von || !$an) {
        $error = "Bitte Pflichtfelder ausfüllen (Fahrzeug, Kennzeichen, Von/An).";
        // Zurück ins Formular
        $title = "Fahrzeugübergabe – Formular";
        require __DIR__.'/../View/uebergabe_form.php';
        return;
    }

    // Helper für Checkbox
    $b = fn($name) => isset($_POST[$name]) ? 1 : 0;

    $sql = "INSERT INTO kfz_uebergabe (
        fahrzeug_id, von_name, an_name, hersteller_modell, kennzeichen, km_aktuell, uhrzeit,
        erschw_schmutz, erschw_regen, erschw_dunkel, erschw_schnee,
        aussen_bemerkung,
        vordersitze, vordersitze_bezug, teppichboden, dachhimmel,
        ruecksitze, ruecksitze_bezug, kofferraum, lade_regal, lade_verkl,
        innenverkl, armaturen, mittelkonsole, sauberkeit,
        chk_schluessel, chk_schein, chk_oel, chk_licht, chk_spiegel, chk_frontscheibe, chk_inspektion,
        chk_hu, chk_uvv, chk_vk_mhd,
        chk_fahrtenbuch, chk_werkstattue, chk_parkuhr, chk_eiskratzer, chk_warnweste, chk_warndreieck,
        chk_dieb_sich, chk_formular_schaden, chk_unfallbericht, chk_ladungssich,
        key_anhaenger, tankkarte, atu_karte, fuehrerschein_gepr, fotos_erstellt, dienstwagen_belehr,
        sonstiges, ort, datum
    ) VALUES (
        :fahrzeug_id, :von_name, :an_name, :hersteller_modell, :kennzeichen, :km_aktuell, :uhrzeit,
        :erschw_schmutz, :erschw_regen, :erschw_dunkel, :erschw_schnee,
        :aussen_bemerkung,
        :vordersitze, :vordersitze_bezug, :teppichboden, :dachhimmel,
        :ruecksitze, :ruecksitze_bezug, :kofferraum, :lade_regal, :lade_verkl,
        :innenverkl, :armaturen, :mittelkonsole, :sauberkeit,
        :chk_schluessel, :chk_schein, :chk_oel, :chk_licht, :chk_spiegel, :chk_frontscheibe, :chk_inspektion,
        :chk_hu, :chk_uvv, :chk_vk_mhd,
        :chk_fahrtenbuch, :chk_werkstattue, :chk_parkuhr, :chk_eiskratzer, :chk_warnweste, :chk_warndreieck,
        :chk_dieb_sich, :chk_formular_schaden, :chk_unfallbericht, :chk_ladungssich,
        :key_anhaenger, :tankkarte, :atu_karte, :fuehrerschein_gepr, :fotos_erstellt, :dienstwagen_belehr,
        :sonstiges, :ort, :datum
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':fahrzeug_id' => $fahrzeug_id,
        ':von_name'    => $von,
        ':an_name'     => $an,
        ':hersteller_modell' => $_POST['hersteller_modell'] ?? null,
        ':kennzeichen' => $kennz,
        ':km_aktuell'  => ($_POST['km_aktuell'] ?? null) !== '' ? (int)$_POST['km_aktuell'] : null,
        ':uhrzeit'     => $_POST['uhrzeit'] ?? null,

        ':erschw_schmutz' => $b('erschw_schmutz'),
        ':erschw_regen'   => $b('erschw_regen'),
        ':erschw_dunkel'  => $b('erschw_dunkel'),
        ':erschw_schnee'  => $b('erschw_schnee'),

        ':aussen_bemerkung' => $_POST['aussen_bemerkung'] ?? null,

        ':vordersitze' => $_POST['vordersitze'] ?? null,
        ':vordersitze_bezug' => $b('vordersitze_bezug'),
        ':teppichboden' => $_POST['teppichboden'] ?? null,
        ':dachhimmel'   => $_POST['dachhimmel'] ?? null,
        ':ruecksitze'   => $_POST['ruecksitze'] ?? null,
        ':ruecksitze_bezug' => $b('ruecksitze_bezug'),
        ':kofferraum'   => $_POST['kofferraum'] ?? null,
        ':lade_regal'   => $b('lade_regal'),
        ':lade_verkl'   => $b('lade_verkl'),
        ':innenverkl'   => $_POST['innenverkl'] ?? null,
        ':armaturen'    => $_POST['armaturen'] ?? null,
        ':mittelkonsole'=> $_POST['mittelkonsole'] ?? null,
        ':sauberkeit'   => $_POST['sauberkeit'] ?? null,

        ':chk_schluessel' => $b('chk_schluessel'),
        ':chk_schein'     => $b('chk_schein'),
        ':chk_oel'        => $b('chk_oel'),
        ':chk_licht'      => $b('chk_licht'),
        ':chk_spiegel'    => $b('chk_spiegel'),
        ':chk_frontscheibe' => $b('chk_frontscheibe'),
        ':chk_inspektion' => $b('chk_inspektion'),

        ':chk_hu'   => $_POST['chk_hu'] ?: null,
        ':chk_uvv'  => $_POST['chk_uvv'] ?: null,
        ':chk_vk_mhd' => $_POST['chk_vk_mhd'] ?: null,

        ':chk_fahrtenbuch' => $b('chk_fahrtenbuch'),
        ':chk_werkstattue' => $b('chk_werkstattue'),
        ':chk_parkuhr'     => $b('chk_parkuhr'),
        ':chk_eiskratzer'  => $b('chk_eiskratzer'),
        ':chk_warnweste'   => $b('chk_warnweste'),
        ':chk_warndreieck' => $b('chk_warndreieck'),
        ':chk_dieb_sich'   => $b('chk_dieb_sich'),
        ':chk_formular_schaden' => $b('chk_formular_schaden'),
        ':chk_unfallbericht'    => $b('chk_unfallbericht'),
        ':chk_ladungssich'      => $b('chk_ladungssich'),

        ':key_anhaenger' => $_POST['key_anhaenger'] ?? null,
        ':tankkarte'     => $_POST['tankkarte'] ?? null,
        ':atu_karte'     => $_POST['atu_karte'] ?? null,
        ':fuehrerschein_gepr' => $b('fuehrerschein_gepr'),
        ':fotos_erstellt'     => $b('fotos_erstellt'),
        ':dienstwagen_belehr' => $b('dienstwagen_belehr'),

        ':sonstiges' => $_POST['sonstiges'] ?? null,
        ':ort'       => $_POST['ort'] ?? null,
        ':datum'     => $datum
    ]);

    $insertId = $pdo->lastInsertId();

    // Daten erneut für Ansicht laden
    $stmt = $pdo->prepare("SELECT * FROM kfz_uebergabe WHERE id = ?");
    $stmt->execute([$insertId]);
    $protocol = $stmt->fetch(PDO::FETCH_ASSOC);

    $title = "Fahrzeugübergabe – Protokoll";
    require __DIR__.'/../View/uebergabe_pdf.php';
}