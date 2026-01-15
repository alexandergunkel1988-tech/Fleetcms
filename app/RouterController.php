<?php
// Router-Logik
function route($uri) {
  
  include __DIR__.'/routes_shifts_snippet.php';
	/********************************************************
	 * Fahrzeug Bereich
	 ********************************************************/
    if (preg_match('#^/fahrzeug/show/(\d+)$#', $uri, $matches)) {
        require __DIR__.'/Controller/FahrzeugController.php';
        fahrzeug_details_show($matches[1]);
        return;
    }
    if (preg_match('#^/fahrzeug/edit/(\d+)$#', $uri, $matches)) {
        require __DIR__.'/Controller/FahrzeugController.php';
        fahrzeug_edit_show($matches[1]); // Deine Edit-Funktion
        return;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && preg_match('#^/fahrzeug/werkstattbesuch/(\d+)$#', $uri, $matches)) {
        require __DIR__.'/Controller/FahrzeugController.php';
        fahrzeug_werkstattbesuch_save((int)$matches[1]);
        return;
    }
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && preg_match('#^/fahrzeug/fahrerwechsel/(\d+)$#', $_SERVER['REQUEST_URI'], $m)) {
        require __DIR__.'/Controller/FahrzeugController.php';
		fahrzeug_fahrerwechsel_save((int)$m[1]);
		return;
	}

  /********************************************************
   * Fahrzeug Bereich
   *********************/
// Übergabe-Formular ohne ID
if (preg_match('#^/uebergabe/form$#', $uri)) {
    require __DIR__.'/Controller/UebergabeController.php';
    uebergabe_form_show();
    return;
}

// Übergabe-Formular mit Fahrzeug-ID
if (preg_match('#^/uebergabe/form/(\d+)$#', $uri, $m)) {
    require __DIR__.'/Controller/UebergabeController.php';
    uebergabe_form_show((int)$m[1]);
    return;
}

// Speichern des Formulars
if (preg_match('#^/uebergabe/save$#', $uri)) {
    require __DIR__.'/Controller/UebergabeController.php';
    uebergabe_save();
    return;
}

/********************************************************
 * Personalakte Bereich
 ********************************************************/

// Liste aller Mitarbeiter
if (preg_match('#^/personal$#', $uri)) {
    require __DIR__ . '/Controller/PersonalController.php';
    personal_list();
    return;
}

// Details eines Mitarbeiters
if (preg_match('#^/personal/show/(\d+)$#', $uri, $m)) {
    require __DIR__ . '/Controller/PersonalController.php';
    personal_show((int)$m[1]);
    return;
}

// Neues Formular
if (preg_match('#^/personal/add$#', $uri)) {
    require __DIR__ . '/Controller/PersonalController.php';
    personal_add_form();
    return;
}

// Speichern neuer Eintrag
if (preg_match('#^/personal/create$#', $uri)) {
    require __DIR__ . '/Controller/PersonalController.php';
    personal_create();
    return;
}

// Bearbeiten Formular
if (preg_match('#^/personal/edit/(\d+)$#', $uri, $m)) {
    require __DIR__ . '/Controller/PersonalController.php';
    personal_edit_form((int)$m[1]);
    return;
}

// Update speichern
if (preg_match('#^/personal/update/(\d+)$#', $uri, $m)) {
    require __DIR__ . '/Controller/PersonalController.php';
    personal_update((int)$m[1]);
    return;
}

if (preg_match('#^/personal/upload_dokument/(\d+)$#', $uri, $m)) {
    require __DIR__.'/Controller/PersonalController.php';
    personal_upload_dokument((int)$m[1]);
    return;
}
  
// Löschen
if (preg_match('#^/personal/delete/(\d+)$#', $uri, $m)) {
    require __DIR__ . '/Controller/PersonalController.php';
    personal_delete((int)$m[1]);
    return;
}
  /*****
  * PDF Viewer
  ******/
// PDF: Liste
if (preg_match('#^/dokumente$#', $uri)) {
    require __DIR__ . '/Controller/DokumenteController.php';
    dokumente_index();
    return;
}

// PDF: Viewer-Seite (iframe)
if (preg_match('#^/dokumente/view$#', $uri)) {
    require __DIR__ . '/Controller/DokumenteController.php';
    dokumente_view();
    return;
}

// PDF: Sichere Auslieferung (inline/download)
if (preg_match('#^/dokumente/serve$#', $uri)) {
    require __DIR__ . '/Controller/DokumenteController.php';
    dokumente_serve();
    return;
}
  
  
  
// Falls keine Route passt → 404
http_response_code(404);
//echo "Seite nicht gefunden: " . htmlspecialchars($uri);
    switch ($uri) {
        case '/':
            require __DIR__.'/View/mp3_player.php'; break;
        case '/login':
            require __DIR__.'/Controller/AuthController.php'; login(); break;
        case '/logout':
            require __DIR__.'/Controller/AuthController.php'; logout(); break;
        case '/intern':
            require __DIR__.'/View/dashboard_view.php'; break;
		case '/fahrzeug':
            require __DIR__.'/Controller/FahrzeugController.php'; fahrzeug_index(); break;
		case '/music':
			require __DIR__.'/View/mp3_player.php'; break;
        default:
            require __DIR__.'/View/404.php'; break;

    }
}
?>
