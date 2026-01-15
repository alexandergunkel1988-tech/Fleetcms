<?php

function login() {
    // Wenn schon eingeloggt, weiterleiten
    if (isset($_SESSION['user_id'])) {
        header("Location: /intern");
        exit;
    }

    require __DIR__ . '/../../config/db.php';
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $passwort = $_POST['password'] ?? '';

        $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
        if ($_SESSION['login_attempts'] >= 10) {
            $error = 'Zu viele Fehlversuche. Bitte versuche es später erneut.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($passwort, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['login_attempts'] = 0;
                header("Location: /intern");
                exit;
            } else {
                $_SESSION['login_attempts']++;
                $error = 'Login fehlgeschlagen! Benutzername oder Passwort falsch.';
            }
        }
    }

    require __DIR__ . '/../View/login_view.php';
}


function logout() {
    session_destroy();
    header("Location: /");
    exit;
}
