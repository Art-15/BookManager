<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

use BookManager\Models\Titulo;

$tituloModel = new Titulo($db);

$id = strtoupper(trim((string) ($_GET['id'] ?? '')));
$titulo = $id !== '' ? $tituloModel->getById($id) : null;

if ($titulo === null) {
    flash('danger', 'El título solicitado no existe.');
    redirect('views/titulos/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    try {
        if ($tituloModel->delete($id)) {
            flash('success', 'El título “' . $titulo['titulo'] . '” se eliminó correctamente.');
        } else {
            flash('warning', 'El título ya no existía en la base de datos.');
        }
    } catch (Throwable $e) {
        error_log('[BookManager] Error al eliminar título: ' . $e->getMessage());
        flash('danger', 'No se pudo eliminar el título porque tiene registros relacionados.');
    }

    redirect('views/titulos/index.php');
}

$pageTitle    = 'Eliminar título';
$activeMenu   = 'titulos';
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
                        <h2 class="h4 mb-1">¿Eliminar este título?</h2>
                        <p class="text-secondary mb-0">Esta acción es permanente y no se puede deshacer.</p>
                    </div>
                </div>

                <dl class="detail-list mb-4">
                    <div>
                        <dt>Código</dt>
                        <dd><span class="code-pill"><?= e($titulo['id_titulo']) ?></span></dd>
                    </div>
                    <div>
                        <dt>Título</dt>
                        <dd class="text-start"><?= e($titulo['titulo']) ?></dd>
                    </div>
                    <div>
                        <dt>Categoría</dt>
                        <dd>
                            <span class="badge <?= e(tipo_clase((string) $titulo['tipo'])) ?>"><?= e(tipo_etiqueta((string) $titulo['tipo'])) ?></span>
                        </dd>
                    </div>
                    <div>
                        <dt>Editorial</dt>
                        <dd><?= e($titulo['nombre_pub'] ?? 'Sin editorial') ?></dd>
                    </div>
                    <div>
                        <dt>Precio</dt>
                        <dd><?= money($titulo['precio']) ?></dd>
                    </div>
                    <div>
                        <dt>Fecha de publicación</dt>
                        <dd><?= e(fecha($titulo['fecha_pub'])) ?></dd>
                    </div>
                </dl>

                <div class="alert alert-warning d-flex gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                    <div>Se eliminará el registro de la tabla <code>titulos</code> y sus vínculos en <code>titulo_autor</code> (ON DELETE CASCADE).</div>
                </div>

                <form method="post" action="<?= url('views/titulos/eliminar.php?id=' . urlencode($id)) ?>" class="d-flex flex-wrap gap-2">
                    <?= csrf_field() ?>
                    <button class="btn btn-danger" type="submit">
                        <i class="bi bi-trash3 me-1" aria-hidden="true"></i> Sí, eliminar título
                    </button>
                    <a class="btn btn-outline-secondary" href="<?= url('views/titulos/index.php') ?>">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
