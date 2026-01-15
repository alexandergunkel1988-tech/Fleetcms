<?php
session_start();
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/RouterController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
route($uri);
