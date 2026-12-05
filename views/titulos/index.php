<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

use BookManager\Models\Titulo;

$tituloModel = new Titulo($db);

$buscar = trim((string) ($_GET['buscar'] ?? ''));
$tipo   = trim((string) ($_GET['tipo'] ?? ''));
$idPub  = trim((string) ($_GET['id_pub'] ?? ''));

if ($tipo !== '' && !array_key_exists($tipo, Titulo::TIPOS)) {
    $tipo = '';
}

$porPagina    = 8;
$total        = $tituloModel->countAll($buscar, $tipo, $idPub);
$totalPaginas = max(1, (int) ceil($total / $porPagina));
$pagina       = min(max(1, (int) ($_GET['pagina'] ?? 1)), $totalPaginas);
$offset       = ($pagina - 1) * $porPagina;

$titulos      = $tituloModel->getAll($buscar, $tipo, $idPub, $porPagina, $offset);
$publicadores = $tituloModel->getPublicadores();

$desde = $total > 0 ? $offset + 1 : 0;
$hasta = min($offset + $porPagina, $total);

$hayFiltros = $buscar !== '' || $tipo !== '' || $idPub !== '';

$pageTitle    = 'Títulos';
$activeMenu   = 'titulos';
$pageSubtitle = 'Inventario de libros: consulta, filtra y administra cada título y su editorial.';

require __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="badge text-bg-light border">
            <i class="bi bi-journal-bookmark me-1" aria-hidden="true"></i>
            <?= number_format($total) ?> <?= $total === 1 ? 'título encontrado' : 'títulos encontrados' ?>
        </span>
    </div>
    <a class="btn btn-primary" href="<?= url('views/titulos/crear.php') ?>">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Nuevo título
    </a>
</div>

<!-- ===================== FILTROS ===================== -->
<div class="filter-bar mb-4">
    <form method="get" action="index.php" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label" for="buscar">Buscar título</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input class="form-control" type="search" id="buscar" name="buscar"
                       value="<?= e($buscar) ?>" placeholder="Código, título o editorial">
            </div>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="tipo">Categoría</label>
            <select class="form-select" id="tipo" name="tipo">
                <option value="">Todas</option>
                <?php foreach (Titulo::TIPOS as $valor => $etiqueta): ?>
                    <option value="<?= e($valor) ?>" <?= selected($valor, $tipo) ?>><?= e($etiqueta) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="id_pub">Editorial</label>
            <select class="form-select" id="id_pub" name="id_pub">
                <option value="">Todas</option>
                <?php foreach ($publicadores as $publicador): ?>
                    <option value="<?= e($publicador['id_pub']) ?>" <?= selected($publicador['id_pub'], $idPub) ?>>
                        <?= e($publicador['nombre_pub']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-1 d-grid">
            <button class="btn btn-primary" type="submit" title="Filtrar">
                <i class="bi bi-funnel" aria-hidden="true"></i><span class="d-md-none ms-1">Filtrar</span>
            </button>
        </div>

        <?php if ($hayFiltros): ?>
            <div class="col-12">
                <a class="btn btn-sm btn-outline-secondary" href="index.php">
                    <i class="bi bi-x-lg me-1" aria-hidden="true"></i> Limpiar filtros
                </a>
            </div>
        <?php endif; ?>
    </form>
</div>

<!-- ===================== LISTADO ===================== -->
<div class="card">
    <?php if ($titulos === []): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-journal-x" aria-hidden="true"></i></div>
            <?php if ($hayFiltros): ?>
                <h3>Sin resultados con los filtros aplicados</h3>
                <p>Prueba con otro término de búsqueda o cambia la categoría y la editorial.</p>
                <a class="btn btn-outline-secondary" href="index.php">Limpiar filtros</a>
            <?php else: ?>
                <h3>Aún no hay títulos registrados</h3>
                <p>Agrega el primer libro al inventario y comienza a construir el catálogo.</p>
                <a class="btn btn-primary" href="<?= url('views/titulos/crear.php') ?>">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Crear el primer título
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Título</th>
                        <th scope="col">Categoría</th>
                        <th scope="col" class="text-end">Precio</th>
                        <th scope="col" class="text-end">Ventas</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($titulos as $titulo): ?>
                        <tr>
                            <td><span class="code-pill"><?= e($titulo['id_titulo']) ?></span></td>
                            <td>
                                <div class="cell-strong"><?= e($titulo['titulo']) ?></div>
                                <div class="cell-muted">
                                    <i class="bi bi-building me-1" aria-hidden="true"></i><?= e($titulo['nombre_pub'] ?? 'Sin editorial') ?>
                                    <?php if (!empty($titulo['fecha_pub'])): ?>
                                        · <?= e(fecha($titulo['fecha_pub'])) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= e(tipo_clase((string) $titulo['tipo'])) ?>"><?= e(tipo_etiqueta((string) $titulo['tipo'])) ?></span>
                            </td>
                            <td class="text-end cell-strong"><?= money($titulo['precio']) ?></td>
                            <td class="text-end"><?= $titulo['total_ventas'] !== null ? number_format((int) $titulo['total_ventas']) : '—' ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a class="action-btn"
                                       href="<?= url('views/titulos/editar.php?id=' . urlencode((string) $titulo['id_titulo'])) ?>"
                                       title="Editar" aria-label="Editar <?= e($titulo['titulo']) ?>">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <a class="action-btn danger"
                                       href="<?= url('views/titulos/eliminar.php?id=' . urlencode((string) $titulo['id_titulo'])) ?>"
                                       title="Eliminar" aria-label="Eliminar <?= e($titulo['titulo']) ?>">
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
                <nav aria-label="Paginación de títulos">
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
