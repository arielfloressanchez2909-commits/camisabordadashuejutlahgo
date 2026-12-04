<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return BASE_PATH . '/' . ltrim($path, '/'); }
function precio(float $n): string { return '$' . number_format($n, 2) . ' MXN'; }

function categorias(): array {
    return db()->query('SELECT * FROM categorias ORDER BY id')->fetchAll();
}
function productos(?string $cat = null, ?int $limite = null, bool $soloDestacados = false): array {
    $sql = 'SELECT p.*, c.nombre AS categoria, c.slug AS cat_slug FROM productos p JOIN categorias c ON c.id = p.categoria_id WHERE 1=1';
    $params = [];
    if ($cat)            { $sql .= ' AND c.slug = :cat'; $params[':cat'] = $cat; }
    if ($soloDestacados) { $sql .= ' AND p.destacado = 1'; }
    $sql .= ' ORDER BY p.destacado DESC, p.id';
    if ($limite)         { $sql .= ' LIMIT ' . (int)$limite; }
    $st = db()->prepare($sql); $st->execute($params);
    return $st->fetchAll();
}
function producto(string $slug): ?array {
    $st = db()->prepare('SELECT p.*, c.nombre AS categoria, c.slug AS cat_slug FROM productos p JOIN categorias c ON c.id = p.categoria_id WHERE p.slug = :s');
    $st->execute([':s' => $slug]);
    return $st->fetch() ?: null;
}
