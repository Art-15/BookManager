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

$errores = [];
$datos   = $tienda;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $datos   = array_merge($tienda, $_POST);
    $datos['id_tienda'] = $id;
    $errores = $tiendaModel->validar($datos, true);

    if ($errores === []) {
        try {
            $tiendaModel->update($id, $datos);

            flash('success', 'La tienda “' . trim((string) ($datos['nombre_tienda'] ?? '')) . '” se actualizó correctamente.');
            redirect('views/tiendas/index.php');
        } catch (RuntimeException $e) {
            $errores['general'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log('[BookManager] Error al actualizar tienda: ' . $e->getMessage());
            $errores['general'] = 'No se pudo actualizar la tienda. Inténtalo de nuevo.';
        }
    }
}

$pageTitle    = 'Editar tienda';
$activeMenu   = 'tiendas';
$pageSubtitle = 'Actualiza la información de la tienda seleccionada.';

$esEdicion = true;
$accion    = url('views/tiendas/editar.php?id=' . urlencode($id));

require __DIR__ . '/../../includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>

    <div class="col-lg-4">
        <div class="info-card mb-4">
            <h3><i class="bi bi-pencil-square me-1" aria-hidden="true"></i> Editando la tienda</h3>
            <dl class="detail-list">
                <div>
                    <dt>Código</dt>
                    <dd><span class="code-pill"><?= e($tienda['id_tienda']) ?></span></dd>
                </div>
                <div>
                    <dt>Nombre actual</dt>
                    <dd><?= e($tienda['nombre_tienda']) ?></dd>
                </div>
                <div>
                    <dt>Ciudad</dt>
                    <dd><?= e($tienda['ciudad'] ?: '—') ?></dd>
                </div>
                <div>
                    <dt>Términos</dt>
                    <dd><?= e($tienda['terminos']) ?></dd>
                </div>
            </dl>
            <p class="form-text mt-3 mb-0">El código es la clave primaria y no puede modificarse.</p>
        </div>

        <div class="danger-zone">
            <h3><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i> Zona sensible</h3>
            <p class="small text-secondary mb-3">Si esta tienda ya no forma parte de la red, puedes eliminarla de forma permanente.</p>
            <a class="btn btn-outline-danger btn-sm"
               href="<?= url('views/tiendas/eliminar.php?id=' . urlencode($id)) ?>">
                <i class="bi bi-trash3 me-1" aria-hidden="true"></i> Eliminar tienda
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
