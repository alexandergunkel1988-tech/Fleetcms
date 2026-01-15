<?php
define('BASEURL', 'https://sdl.nxt-online.de');

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: /login');
        exit;
    }
}

function log_event($pdo, $table, $record_id, $event_type, $details = null, $user_id = null) {
    $sql = "INSERT INTO eventlog (table_name, record_id, user_id, event_type, event_time, details)
            VALUES (?, ?, ?, ?, NOW(), ?)";
    $pdo->prepare($sql)->execute([
        $table,
        $record_id,
        $user_id ?: ($_SESSION['user_id'] ?? null),
        $event_type,
        $details
    ]);
}





?>
