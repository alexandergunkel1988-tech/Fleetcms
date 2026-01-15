<?php
// ==== SHIFTPLANNER ROUTEN (per preg_match) ====
// Kalender-Ansicht
if (preg_match('#^/shifts$#', $uri)) {
  require __DIR__.'/Controller/ShiftsController.php'; shifts_index(); return;
}
// Events JSON
if (preg_match('#^/shifts/json$#', $uri)) {
  require __DIR__.'/Controller/ShiftsController.php'; shifts_json(); return;
}
// Neu (Form POST)
if (preg_match('#^/shifts/store$#', $uri) && $_SERVER['REQUEST_METHOD']==='POST') {
  require __DIR__.'/Controller/ShiftsController.php'; shifts_store(); return;
}
// Bearbeiten (Form POST)
if (preg_match('#^/shifts/update/(\d+)$#', $uri, $m) && $_SERVER['REQUEST_METHOD']==='POST') {
  require __DIR__.'/Controller/ShiftsController.php'; shifts_update((int)$m[1]); return;
}
// Drag & Drop / Resize (AJAX POST)
if (preg_match('#^/shifts/drag-update$#', $uri) && $_SERVER['REQUEST_METHOD']==='POST') {
  require __DIR__.'/Controller/ShiftsController.php'; shifts_drag_update(); return;
}
// Löschen
if (preg_match('#^/shifts/delete/(\d+)$#', $uri, $m)) {
  require __DIR__.'/Controller/ShiftsController.php'; shifts_delete((int)$m[1]); return;
}
// Veröffentlichen (Batch)
if (preg_match('#^/shifts/publish$#', $uri) && $_SERVER['REQUEST_METHOD']==='POST') {
  require __DIR__.'/Controller/ShiftsController.php'; shifts_publish(); return;
}
