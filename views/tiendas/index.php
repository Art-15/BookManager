<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

use BookManager\Models\Tienda;

$tiendaModel = new Tienda($db);

$buscar      = trim((string) ($_GET['buscar'] ?? ''));
$porPagina   = 8;
$total       = $tiendaModel->countAll($buscar);
$totalPaginas = max(1, (int) ceil($total / $porPagina));
$pagina      = min(max(1, (int) ($_GET['pagina'] ?? 1)), $totalPaginas);
$offset      = ($pagina - 1) * $porPagina;

$tiendas = $tiendaModel->getAll($buscar, $porPagina, $offset);

$desde = $total > 0 ? $offset + 1 : 0;
$hasta = min($offset + $porPagina, $total);

$pageTitle    = 'Tiendas';
$activeMenu   = 'tiendas';
$pageSubtitle = 'Administra la red de distribución: crea, consulta, edita y elimina tiendas.';

require __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="badge text-bg-light border">
            <i class="bi bi-shop me-1" aria-hidden="true"></i>
            <?= number_format($total) ?> <?= $total === 1 ? 'tienda registrada' : 'tiendas registradas' ?>
        </span>
    </div>
    <a class="btn btn-primary" href="<?= url('views/tiendas/crear.php') ?>">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Nueva tienda
    </a>
</div>

<!-- ===================== FILTRO ===================== -->
<div class="filter-bar mb-4">
    <form method="get" action="index.php" class="row g-2 align-items-end">
        <div class="col-md-8 col-lg-6">
            <label class="form-label" for="buscar">Buscar tienda</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input class="form-control" type="search" id="buscar" name="buscar"
                       value="<?= e($buscar) ?>" placeholder="Código, nombre, ciudad o estado">
            </div>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" type="submit">Filtrar</button>
        </div>
        <?php if ($buscar !== ''): ?>
            <div class="col-auto">
                <a class="btn btn-outline-secondary" href="index.php">Limpiar</a>
            </div>
        <?php endif; ?>
    </form>
</div>

<!-- ===================== LISTADO ===================== -->
<div class="card">
    <?php if ($tiendas === []): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-shop-window" aria-hidden="true"></i></div>
            <?php if ($buscar !== ''): ?>
                <h3>Sin resultados para “<?= e($buscar) ?>”</h3>
                <p>Prueba con otro código, nombre o ciudad.</p>
                <a class="btn btn-outline-secondary" href="index.php">Limpiar búsqueda</a>
            <?php else: ?>
                <h3>Aún no hay tiendas registradas</h3>
                <p>Comienza agregando el primer punto de venta a la red de distribución.</p>
                <a class="btn btn-primary" href="<?= url('views/tiendas/crear.php') ?>">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Crear la primera tienda
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Tienda</th>
                        <th scope="col">Ubicación</th>
                        <th scope="col">Código postal</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tiendas as $tienda): ?>
                        <tr>
                            <td><span class="code-pill"><?= e($tienda['id_tienda']) ?></span></td>
                            <td>
                                <div class="cell-strong"><?= e($tienda['nombre_tienda']) ?></div>
                                <div class="cell-muted"><?= e($tienda['direcc_tienda'] ?: 'Sin dirección registrada') ?></div>
                            </td>
                            <td>
                                <div><?= e($tienda['ciudad'] ?: '—') ?></div>
                                <div class="cell-muted">
                                    <?= e($tienda['estado'] ?: 'Sin estado') ?><?= $tienda['pais'] ? ' · ' . e($tienda['pais']) : '' ?>
                                </div>
                            </td>
                            <td>
                                <span class="code-pill"><?= e($tienda['cod_postal'] ?: '—') ?></span>
                                <div class="cell-muted"><?= e($tienda['terminos']) ?></div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a class="action-btn"
                                       href="<?= url('views/tiendas/editar.php?id=' . urlencode((string) $tienda['id_tienda'])) ?>"
                                       title="Editar" aria-label="Editar <?= e($tienda['nombre_tienda']) ?>">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <a class="action-btn danger"
                                       href="<?= url('views/tiendas/eliminar.php?id=' . urlencode((string) $tienda['id_tienda'])) ?>"
                                       title="Eliminar" aria-label="Eliminar <?= e($tienda['nombre_tienda']) ?>">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3 border-top">
            <p class="mb-0 cell-muted">
                Mostrando <strong><?= $desde ?></strong>–<strong><?= $hasta ?></strong>
                de <strong><?= number_format($total) ?></strong> registros
            </p>

            <?php if ($totalPaginas > 1): ?>
                <?php
                $desdePagina = max(1, $pagina - 2);
                $hastaPagina = min($totalPaginas, $desdePagina + 4);
                $desdePagina = max(1, $hastaPagina - 4);
                ?>
                <nav aria-label="Paginación de tiendas">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="index.php<?= e(query_url(['pagina' => $pagina - 1])) ?>"
                               aria-label="Página anterior">
                                <i class="bi bi-chevron-left" aria-hidden="true"></i>
                            </a>
                        </li>

                        <?php for ($i = $desdePagina; $i <= $hastaPagina; $i++): ?>
                            <li class="page-item <?= $i === $pagina ? 'active' : '' ?>">
                                <a class="page-link" href="index.php<?= e(query_url(['pagina' => $i])) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
                            <a class="page-link" href="index.php<?= e(query_url(['pagina' => $pagina + 1])) ?>"
                               aria-label="Página siguiente">
                                <i class="bi bi-chevron-right" aria-hidden="true"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
