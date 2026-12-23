<?php
/** @var int $pagina @var int $total @var int $porPagina @var string $base */
$paginas = (int) ceil(($total ?? 0) / max(1, $porPagina ?? 9));
if ($paginas <= 1) {
    return;
}
$query = $_GET ?? [];
$url = static function (int $p) use ($base, $query): string {
    $query['pagina'] = $p;

    return site_url($base) . '?' . http_build_query($query);
};
?>
<nav class="d-flex justify-content-center mt-4" aria-label="Paginacion">
    <ul class="pagination">
        <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $pagina > 1 ? esc($url($pagina - 1), 'attr') : '#' ?>" aria-label="Anterior">&laquo;</a>
        </li>
        <?php for ($p = 1; $p <= $paginas; $p++): ?>
            <li class="page-item <?= $p === $pagina ? 'active' : '' ?>">
                <a class="page-link" href="<?= esc($url($p), 'attr') ?>"><?= $p ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?= $pagina >= $paginas ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $pagina < $paginas ? esc($url($pagina + 1), 'attr') : '#' ?>" aria-label="Siguiente">&raquo;</a>
        </li>
    </ul>
</nav>
