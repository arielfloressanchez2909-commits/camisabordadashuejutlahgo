<?php
require_once __DIR__ . '/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true,
        'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_campo(): string { return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">'; }
function csrf_ok(): bool {
    return isset($_POST['csrf']) && is_string($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']);
}
function ir(string $ruta) { header('Location: ' . url($ruta)); exit; }
function usuario(): ?array {
    static $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['uid'])) {
            $st = db()->prepare('SELECT id, nombre, correo, telefono, rol FROM usuarios WHERE id = ?');
            $st->execute([$_SESSION['uid']]);
            $u = $st->fetch() ?: null;
        }
    }
    return $u;
}
function requiere_login(string $volver = 'checkout'): array {
    $u = usuario();
    if (!$u) { $_SESSION['volver'] = $volver; ir('ingresar'); }
    return $u;
}
function post_valido(): void {
    if (!csrf_ok()) { http_response_code(400); exit('Solicitud no válida. Regresa e inténtalo de nuevo.'); }
}

function es_admin(): bool { $u = usuario(); return $u && ($u['rol'] ?? '') === 'admin'; }
function requiere_admin(): array {
    $u = usuario();
    if (!$u) { $_SESSION['volver'] = 'admin/'; ir('ingresar'); }
    if (($u['rol'] ?? '') !== 'admin') { http_response_code(403); exit('Acceso restringido a administradores.'); }
    return $u;
}
