<?php
// Cabecera común del panel: exige rol admin, no se indexa y arma el menú.
require_once __DIR__ . '/../includes/sesion.php';
require_once __DIR__ . '/../includes/pedidos.php';
require_once __DIR__ . '/../includes/tickets.php';
$admin = requiere_admin();
header('X-Robots-Tag: noindex, nofollow');
function admin_cabecera(string $titulo, string $actual): void {
    global $seo;
    $seo = ['title' => $titulo . ' | Administración', 'description' => 'Panel de administración', 'robots' => 'noindex,nofollow', 'canonical' => url('admin/')];
    include __DIR__ . '/../includes/header.php';
    $items = ['index' => 'Resumen', 'pedidos' => 'Pedidos', 'productos' => 'Productos y existencias', 'tickets' => 'Tickets', 'blog' => 'Blog', 'mensajes' => 'Mensajes'];
    echo '<nav class="admin-nav" aria-label="Administración">';
    foreach ($items as $k => $n) echo '<a href="' . e(url('admin/' . ($k === 'index' ? '' : $k . '.php'))) . '"' . ($k === $actual ? ' aria-current="page"' : '') . '>' . e($n) . '</a>';
    echo '</nav>';
}
function admin_flash(): void {
    if (!empty($_SESSION['admin_ok'])) { echo '<p class="aviso aviso-ok" role="status">' . e($_SESSION['admin_ok']) . '</p>'; unset($_SESSION['admin_ok']); }
}
function admin_volver(string $archivo, string $msg): void { $_SESSION['admin_ok'] = $msg; header('Location: ' . url('admin/' . $archivo)); exit; }
