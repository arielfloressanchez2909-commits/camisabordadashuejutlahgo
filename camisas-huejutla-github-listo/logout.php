<?php
require_once __DIR__ . '/includes/sesion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $_SESSION = [];
    session_destroy();
}
ir('');
