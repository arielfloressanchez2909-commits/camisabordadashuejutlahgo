<?php
function entradas(?int $limite = null): array {
    $sql = 'SELECT * FROM entradas WHERE publicado = 1 ORDER BY creado DESC';
    if ($limite) $sql .= ' LIMIT ' . (int)$limite;
    return db()->query($sql)->fetchAll();
}
function entrada(string $slug): ?array {
    $st = db()->prepare('SELECT * FROM entradas WHERE slug = ? AND publicado = 1'); $st->execute([$slug]);
    return $st->fetch() ?: null;
}
/** Botones para compartir en redes (solo enlaces, sin scripts de terceros). */
function botones_compartir(string $urlAbsoluta, string $titulo): string {
    $u = rawurlencode($urlAbsoluta); $t = rawurlencode($titulo);
    return '<p class="compartir"><strong>Compartir:</strong> '
      . '<a rel="noopener" target="_blank" title="Compartir en Facebook" href="https://www.facebook.com/sharer/sharer.php?u=' . $u . '">Facebook</a> · '
      . '<a rel="noopener" target="_blank" title="Compartir en X" href="https://twitter.com/intent/tweet?url=' . $u . '&amp;text=' . $t . '">X</a> · '
      . '<a rel="noopener" target="_blank" title="Compartir por WhatsApp" href="https://wa.me/?text=' . $t . '%20' . $u . '">WhatsApp</a></p>';
}
