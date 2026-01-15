<?php
// /model/fahrzeug_model.php

function fahrzeug_findById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM flotte WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getAllImages($dir) {
    if (!is_dir($dir)) return [];
    $files = array_filter(scandir($dir), function($f){
        return preg_match('/\.(jpg|jpeg|png|gif)$/i', $f);
    });
    return array_map(function($f) use ($dir){ return $dir.$f; }, $files);
}

function fahrzeug_getWartungen($pdo, $kfz) {
    $stmt = $pdo->prepare("SELECT * FROM wartung WHERE fahrzeug_id = ? ORDER BY wartungs_datum DESC");
    $stmt->execute([$kfz]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fahrzeug_getFahrerHistory($pdo, $kfz) {
    $stmt = $pdo->prepare("SELECT * FROM driver_history WHERE dr_kfz_id = ? ORDER BY dr_datum DESC");
    $stmt->execute([$kfz]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fahrzeug_getWerkstaetten($pdo) {
    return $pdo->query("SELECT werkstatt_id, werkstatt_name FROM werkstatt ORDER BY werkstatt_name")->fetchAll(PDO::FETCH_ASSOC);
}

function werkstatt_name($pdo, $id) {
    $stmt = $pdo->prepare("SELECT werkstatt_name FROM werkstatt WHERE werkstatt_id = ?");
    $stmt->execute([$id]);
    $w = $stmt->fetch();
    return $w ? $w['werkstatt_name'] : '';
}
