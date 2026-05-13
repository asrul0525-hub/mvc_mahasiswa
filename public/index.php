<?php
if (!session_id()) session_start();

// Definisikan BASEURL
define('BASEURL', 'http://localhost/mvc_mahasiswa/public');

// Autoload Core (Manual)
require_once '../core/Router.php';
require_once '../core/Controller.php';
require_once '../core/Database.php';

// Inisialisasi Router
$app = new Router();