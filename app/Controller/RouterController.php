<?php
// Router-Logik
function route($uri) {

    // Fahrzeug-Detailseite (z.B. /fahrzeug/13)
    if (preg_match('#^/fahrzeug/show/(\d+)$#', $uri, $matches)) {
        require __DIR__.'/FahrzeugController.php';
        fahrzeug_details_show($matches[1]);
        return;
    }

    // Fahrzeug-Bearbeiten (z.B. /fahrzeug/edit/13)
    if (preg_match('#^/fahrzeug/edit/(\d+)$#', $uri, $matches)) {
        require __DIR__.'/FahrzeugController.php';
        fahrzeug_edit_show($matches[1]); // Deine Edit-Funktion

        return;
    }

    switch ($uri) {
        case '/':
        case '/login':
            require __DIR__.'/AuthController.php'; login(); break;
        case '/logout':
            require __DIR__.'/AuthController.php'; logout(); break;
        case '/dashboard':
            require __DIR__.'/DashboardController.php'; dashboard_index(); break;
		case '/fahrzeug':
            require __DIR__.'/FahrzeugController.php'; fahrzeug_index(); break;
		case '/krueger':
            require __DIR__.'/KruegerController.php'; krueger_index(); break;
		case '/heemann':
            require __DIR__.'/HeemannController.php'; heemann_index(); break;
        /*case '/fahrer':
            require __DIR__.'/FahrerController.php'; fahrer_index(); break;
        case '/werkstaetten':
            require __DIR__.'/WerkstaettenController.php'; werkstaetten_index(); break;
        case '/wartung':
            require __DIR__.'/WartungController.php'; wartung_index(); break;
        case '/uebergabe_pdf':
            require __DIR__.'/UebergabeController.php'; uebergabe_pdf(); break;
		*/
        default:
            require __DIR__.'/../View/404.php'; break;

    }
}
?>
