<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

use BookManager\Models\Tienda;

$tiendaModel = new Tienda($db);

$id = strtoupper(trim((string) ($_GET['id'] ?? '')));
$tienda = $id !== '' ? $tiendaModel->getById($id) : null;

if ($tienda === null) {
    flash('danger', 'La tienda solicitada no existe.');
    redirect('views/tiendas/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    try {
        if ($tiendaModel->delete($id)) {
            flash('success', 'La tienda “' . $tienda['nombre_tienda'] . '” se eliminó correctamente.');
        } else {
            flash('warning', 'La tienda ya no existía en la base de datos.');
        }
    } catch (Throwable $e) {
        error_log('[BookManager] Error al eliminar tienda: ' . $e->getMessage());
        flash('danger', 'No se pudo eliminar la tienda porque tiene registros relacionados.');
    }

    redirect('views/tiendas/index.php');
}

$pageTitle    = 'Eliminar tienda';
$activeMenu   = 'tiendas';
$pageSubtitle = 'Revisa la información antes de confirmar la eliminación.';

require __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="card border-danger-subtle">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="stat-icon rose flex-shrink-0">
                        <i class="bi bi-trash3" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1">¿Eliminar esta tienda?</h2>
                        <p class="text-secondary mb-0">Esta acción es permanente y no se puede deshacer.</p>
                    </div>
                </div>

                <dl class="detail-list mb-4">
                    <div>
                        <dt>Código</dt>
                        <dd><span class="code-pill"><?= e($tienda['id_tienda']) ?></span></dd>
                    </div>
                    <div>
                        <dt>Nombre</dt>
                        <dd><?= e($tienda['nombre_tienda']) ?></dd>
                    </div>
                    <div>
                        <dt>Dirección</dt>
                        <dd><?= e($tienda['direcc_tienda'] ?: '—') ?></dd>
                    </div>
                    <div>
                        <dt>Ciudad / Estado / País</dt>
                        <dd>
                            <?= e($tienda['ciudad'] ?: '—') ?><?= $tienda['estado'] ? ', ' . e($tienda['estado']) : '' ?><?= $tienda['pais'] ? ' · ' . e($tienda['pais']) : '' ?>
                        </dd>
                    </div>
                    <div>
                        <dt>Código postal</dt>
                        <dd><?= e($tienda['cod_postal'] ?: '—') ?></dd>
                    </div>
                    <div>
                        <dt>Términos de pago</dt>
                        <dd><?= e($tienda['terminos']) ?></dd>
                    </div>
                </dl>

                <div class="alert alert-warning d-flex gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                    <div>Al confirmar, el registro se borrará de la tabla <code>tiendas</code> mediante una sentencia preparada.</div>
                </div>

                <form method="post" action="<?= url('views/tiendas/eliminar.php?id=' . urlencode($id)) ?>" class="d-flex flex-wrap gap-2">
                    <?= csrf_field() ?>
                    <button class="btn btn-danger" type="submit">
                        <i class="bi bi-trash3 me-1" aria-hidden="true"></i> Sí, eliminar tienda
                    </button>
                    <a class="btn btn-outline-secondary" href="<?= url('views/tiendas/index.php') ?>">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
