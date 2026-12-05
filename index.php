<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use BookManager\Models\Publicador;
use BookManager\Models\Tienda;
use BookManager\Models\Titulo;

$tiendaModel     = new Tienda($db);
$tituloModel     = new Titulo($db);
$publicadorModel = new Publicador($db);

$totalTiendas     = $tiendaModel->countAll();
$totalCiudades    = $tiendaModel->totalCiudades();
$totalTitulos     = $tituloModel->countAll();
$totalPublicadores = $publicadorModel->countAll();
$estadisticas     = $tituloModel->getEstadisticas();
$masCaros         = $tituloModel->getMasCaros(5);
$tiendas          = $tiendaModel->getAll('', 5);

$porTipo = $estadisticas['por_tipo'];
$maximoTipo = 1;

foreach ($porTipo as $fila) {
    $maximoTipo = max($maximoTipo, (int) $fila['total']);
}

$pageTitle    = 'Panel de control';
$activeMenu   = 'inicio';
$pageSubtitle = 'Resumen general del inventario y de la red de distribución.';

require __DIR__ . '/includes/header.php';
?>

<!-- ===================== BIENVENIDA ===================== -->
<section class="hero-card mb-4">
    <div>
        <span class="hero-eyebrow">Bienvenido de nuevo</span>
        <h2>Tu librería, organizada en un solo lugar</h2>
        <p>Administra el inventario de títulos, las editoriales y la red de tiendas con una arquitectura POO y consultas preparadas.</p>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-light" href="<?= url('views/titulos/crear.php') ?>">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Nuevo título
            </a>
            <a class="btn btn-outline-light" href="<?= url('views/tiendas/index.php') ?>">
                <i class="bi bi-shop me-1" aria-hidden="true"></i> Ver tiendas
            </a>
        </div>
    </div>
    <div class="hero-illustration d-none d-md-block" aria-hidden="true">
        <i class="bi bi-book"></i>
    </div>
</section>

<!-- ===================== INDICADORES ===================== -->
<section class="row g-3 mb-4" aria-label="Indicadores generales">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon indigo"><i class="bi bi-shop" aria-hidden="true"></i></div>
            <div>
                <div class="stat-value"><?= number_format($totalTiendas) ?></div>
                <div class="stat-label">Tiendas</div>
                <div class="stat-meta"><?= number_format($totalCiudades) ?> ciudades con presencia</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon emerald"><i class="bi bi-journal-bookmark" aria-hidden="true"></i></div>
            <div>
                <div class="stat-value"><?= number_format($totalTitulos) ?></div>
                <div class="stat-label">Títulos</div>
                <div class="stat-meta"><?= number_format($estadisticas['sin_precio']) ?> sin precio asignado</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-building" aria-hidden="true"></i></div>
            <div>
                <div class="stat-value"><?= number_format($totalPublicadores) ?></div>
                <div class="stat-label">Editoriales</div>
                <div class="stat-meta">Registradas en publicadores</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon sky"><i class="bi bi-cash-stack" aria-hidden="true"></i></div>
            <div>
                <div class="stat-value"><?= money($estadisticas['valor']) ?></div>
                <div class="stat-label">Valor del inventario</div>
                <div class="stat-meta">Precio promedio: <?= money($estadisticas['promedio']) ?></div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CATEGORÍAS Y ACCIONES ===================== -->
<section class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h2>Títulos por categoría</h2>
                    <p>Distribución del inventario según el tipo de publicación.</p>
                </div>
                <a class="btn btn-sm btn-outline-secondary" href="<?= url('views/titulos/index.php') ?>">Ver todos</a>
            </div>
            <div class="card-body">
                <?php if ($porTipo === []): ?>
                    <div class="empty-state py-4">
                        <div class="empty-icon"><i class="bi bi-journal-x" aria-hidden="true"></i></div>
                        <h3>Aún no hay títulos registrados</h3>
                        <p>Agrega el primer libro para comenzar a visualizar las estadísticas.</p>
                        <a class="btn btn-primary" href="<?= url('views/titulos/crear.php') ?>">Crear título</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($porTipo as $fila): ?>
                        <?php
                        $cantidad = (int) $fila['total'];
                        $porcentaje = $maximoTipo > 0 ? (int) round(($cantidad / $maximoTipo) * 100) : 0;
                        ?>
                        <div class="type-row">
                            <div class="type-row-head">
                                <span>
                                    <span class="badge <?= e(tipo_clase((string) $fila['tipo'])) ?> me-1"><?= e(tipo_etiqueta((string) $fila['tipo'])) ?></span>
                                </span>
                                <span><?= number_format($cantidad) ?> <?= $cantidad === 1 ? 'título' : 'títulos' ?></span>
                            </div>
                            <div class="progress" role="progressbar"
                                 aria-label="<?= e(tipo_etiqueta((string) $fila['tipo'])) ?>"
                                 aria-valuenow="<?= $porcentaje ?>" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: <?= $porcentaje ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h2>Acciones rápidas</h2>
                <p>Los flujos más utilizados del sistema.</p>
            </div>
            <div class="card-body">
                <a class="quick-action" href="<?= url('views/tiendas/crear.php') ?>">
                    <span class="qa-icon"><i class="bi bi-shop-window" aria-hidden="true"></i></span>
                    <span>
                        <strong>Registrar una tienda</strong>
                        <small>Añade un punto a la red de distribución</small>
                    </span>
                    <i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i>
                </a>

                <a class="quick-action" href="<?= url('views/titulos/crear.php') ?>">
                    <span class="qa-icon"><i class="bi bi-journal-plus" aria-hidden="true"></i></span>
                    <span>
                        <strong>Agregar un título</strong>
                        <small>Incorpora un libro al inventario</small>
                    </span>
                    <i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i>
                </a>

                <a class="quick-action" href="<?= url('views/tiendas/index.php') ?>">
                    <span class="qa-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <span>
                        <strong>Explorar tiendas</strong>
                        <small>Consulta, edita o elimina registros</small>
                    </span>
                    <i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i>
                </a>

                <a class="quick-action" href="<?= url('views/titulos/index.php') ?>">
                    <span class="qa-icon"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <span>
                        <strong>Buscar en el catálogo</strong>
                        <small>Filtra por categoría o editorial</small>
                    </span>
                    <i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===================== TABLAS RESUMEN ===================== -->
<section class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h2>Títulos con mayor precio</h2>
                    <p>Los cinco libros más costosos del catálogo.</p>
                </div>
                <a class="btn btn-sm btn-outline-secondary" href="<?= url('views/titulos/index.php') ?>">Catálogo</a>
            </div>
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Título</th>
                            <th scope="col">Categoría</th>
                            <th scope="col" class="text-end">Precio</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($masCaros === []): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Sin títulos con precio registrado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($masCaros as $libro): ?>
                                <tr>
                                    <td>
                                        <div class="cell-strong"><?= e($libro['titulo']) ?></div>
                                        <div class="cell-muted"><?= e($libro['nombre_pub'] ?? 'Sin editorial') ?></div>
                                    </td>
                                    <td>
                                        <span class="badge <?= e(tipo_clase((string) $libro['tipo'])) ?>"><?= e(tipo_etiqueta((string) $libro['tipo'])) ?></span>
                                    </td>
                                    <td class="text-end cell-strong"><?= money($libro['precio']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h2>Red de tiendas</h2>
                    <p>Primeras tiendas registradas.</p>
                </div>
                <a class="btn btn-sm btn-outline-secondary" href="<?= url('views/tiendas/index.php') ?>">Gestionar</a>
            </div>
            <div class="card-body">
                <?php if ($tiendas === []): ?>
                    <div class="empty-state py-4">
                        <div class="empty-icon"><i class="bi bi-shop" aria-hidden="true"></i></div>
                        <h3>Sin tiendas todavía</h3>
                        <p>Registra la primera tienda de la red de distribución.</p>
                        <a class="btn btn-primary" href="<?= url('views/tiendas/crear.php') ?>">Crear tienda</a>
                    </div>
                <?php else: ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($tiendas as $tienda): ?>
                            <li class="d-flex align-items-center gap-3 py-2 border-bottom">
                                <span class="qa-icon"><i class="bi bi-shop" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="cell-strong text-truncate"><?= e($tienda['nombre_tienda']) ?></div>
                                    <div class="cell-muted">
                                        <?= e($tienda['ciudad'] ?: 'Sin ciudad') ?><?= $tienda['estado'] ? ', ' . e($tienda['estado']) : '' ?>
                                    </div>
                                </div>
                                <a class="action-btn" href="<?= url('views/tiendas/editar.php?id=' . urlencode((string) $tienda['id_tienda'])) ?>"
                                   title="Editar <?= e($tienda['nombre_tienda']) ?>" aria-label="Editar <?= e($tienda['nombre_tienda']) ?>">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
