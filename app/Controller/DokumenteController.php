<?php
// Controller/DokumenteController.php

function dokumente_base_dir(): string {
    // PDFs liegen unter /public/uploads/pdfs
    $baseDir = realpath(__DIR__ . '/../../public/uploads/personal/1/');
    if ($baseDir === false) {
        // Falls Ordner noch nicht existiert, versuchen anzulegen
        $try = __DIR__ . '/../../public/uploads/personal/1/';
        if (!is_dir($try)) {
            @mkdir($try, 0775, true);
        }
        $baseDir = realpath($try);
    }
    return $baseDir ?: __DIR__ . '/../../public/uploads/personal/1/';
}

function dokumente_index() {
    require_login(); // wenn du Login erzwingst
    $baseDir = dokumente_base_dir();

    $files = [];
    if (is_dir($baseDir)) {
        foreach (scandir($baseDir) as $f) {
            if ($f === '.' || $f === '..') continue;
            if (preg_match('/\.pdf$/i', $f)) {
                $path = $baseDir . DIRECTORY_SEPARATOR . $f;
                if (is_file($path)) {
                    $files[] = [
                        'name' => $f,
                        'size' => filesize($path),
                        'mtime'=> filemtime($path),
                    ];
                }
            }
        }
        // nach Name sortieren (A-Z)
        usort($files, fn($a,$b) => strcasecmp($a['name'],$b['name']));
    }

    $title = "PDF-Dokumente";
    require __DIR__ . '/../View/dokumente_list.php';
}

function dokumente_view() {
    require_login();
    if (empty($_GET['f'])) {
        header('Location: /dokumente');
        exit;
    }
    // Nur Dateiname (ohne Pfad)
    $file = basename($_GET['f']);
    // einfache PDF-Prüfung
    if (!preg_match('/\.pdf$/i', $file)) {
        header('Location: /dokumente');
        exit;
    }
    $title = "PDF anzeigen";
    require __DIR__ . '/../View/dokumente_viewer.php';
}

function dokumente_serve() {
    require_login();
    $baseDir = dokumente_base_dir();

    if (empty($_GET['f'])) {
        http_response_code(400);
        exit('Fehlender Parameter.');
    }

    $requested = basename($_GET['f']);
    if (!preg_match('/\.pdf$/i', $requested)) {
        http_response_code(400);
        exit('Nur PDF-Dateien erlaubt.');
    }

    $fullPath = realpath($baseDir . DIRECTORY_SEPARATOR . $requested);
    if ($fullPath === false || strpos($fullPath, $baseDir) !== 0 || !is_file($fullPath)) {
        http_response_code(404);
        exit('Datei nicht gefunden.');
    }

    $inline = (isset($_GET['inline']) && $_GET['inline'] === '1');
    $filename = $requested;
    $filesize = filesize($fullPath);

    header('Content-Type: application/pdf');
    header('Content-Length: ' . $filesize);
    header('X-Content-Type-Options: nosniff');
    header('Accept-Ranges: none');

    $disp = $inline ? 'inline' : 'attachment';
    header('Content-Disposition: ' . $disp . '; filename="' . rawurlencode($filename) . '"');

    readfile($fullPath);
    exit;
}
