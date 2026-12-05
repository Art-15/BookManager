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

$publicadores = $tituloModel->getPublicadores();
$errores = [];
$datos   = $titulo;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $datos = array_merge($titulo, $_POST);
    $datos['id_titulo'] = $id;
    $errores = $tituloModel->validar($datos, true);

    if ($errores === []) {
        try {
            $tituloModel->update($id, $datos);

            flash('success', 'El título “' . trim((string) ($datos['titulo'] ?? '')) . '” se actualizó correctamente.');
            redirect('views/titulos/index.php');
        } catch (RuntimeException $e) {
            $errores['general'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log('[BookManager] Error al actualizar título: ' . $e->getMessage());
            $errores['general'] = 'No se pudo actualizar el título. Inténtalo de nuevo.';
        }
    }
}

$pageTitle    = 'Editar título';
$activeMenu   = 'titulos';
$pageSubtitle = 'Modifica los datos del libro seleccionado.';

$esEdicion = true;
$accion    = url('views/titulos/editar.php?id=' . urlencode($id));

require __DIR__ . '/../../includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>

    <div class="col-lg-4">
        <div class="info-card mb-4">
            <h3><i class="bi bi-pencil-square me-1" aria-hidden="true"></i> Editando el título</h3>
            <dl class="detail-list">
                <div>
                    <dt>Código</dt>
                    <dd><span class="code-pill"><?= e($titulo['id_titulo']) ?></span></dd>
                </div>
                <div>
                    <dt>Título actual</dt>
                    <dd class="text-start"><?= e($titulo['titulo']) ?></dd>
                </div>
                <div>
                    <dt>Editorial</dt>
                    <dd><?= e($titulo['nombre_pub'] ?? 'Sin editorial') ?></dd>
                </div>
                <div>
                    <dt>Precio actual</dt>
                    <dd><?= money($titulo['precio']) ?></dd>
                </div>
            </dl>
            <p class="form-text mt-3 mb-0">El código es la clave primaria y no puede modificarse.</p>
        </div>

        <div class="danger-zone">
            <h3><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i> Zona sensible</h3>
            <p class="small text-secondary mb-3">Eliminar el título también borrará sus relaciones con autores (ON DELETE CASCADE).</p>
            <a class="btn btn-outline-danger btn-sm"
               href="<?= url('views/titulos/eliminar.php?id=' . urlencode($id)) ?>">
                <i class="bi bi-trash3 me-1" aria-hidden="true"></i> Eliminar título
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
