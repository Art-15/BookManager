<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

use BookManager\Models\Titulo;

$tituloModel  = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$errores = [];
$datos = [
    'id_titulo'    => '',
    'titulo'       => '',
    'tipo'         => '',
    'id_pub'       => '',
    'precio'       => '',
    'avance'       => '',
    'total_ventas' => '',
    'notas'        => '',
    'fecha_pub'    => date('Y-m-d'),
    'contrato'     => '1',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $datos   = $_POST;
    $errores = $tituloModel->validar($datos);

    if ($errores === []) {
        try {
            $tituloModel->create($datos);

            flash('success', 'El título “' . trim((string) ($datos['titulo'] ?? '')) . '” se registró correctamente.');
            redirect('views/titulos/index.php');
        } catch (RuntimeException $e) {
            $errores['general'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log('[BookManager] Error al crear título: ' . $e->getMessage());
            $errores['general'] = 'No se pudo guardar el título. Inténtalo de nuevo.';
        }
    }
}

$pageTitle    = 'Nuevo título';
$activeMenu   = 'titulos';
$pageSubtitle = 'Incorpora un libro al inventario y asígnalo a su editorial.';

$esEdicion = false;
$accion    = url('views/titulos/crear.php');

require __DIR__ . '/../../includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>

    <div class="col-lg-4">
        <div class="info-card mb-4">
            <h3><i class="bi bi-info-circle me-1" aria-hidden="true"></i> Datos del título</h3>
            <ul class="tip-list">
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>El código es la clave primaria: hasta 6 caracteres (por ejemplo <strong>BU1032</strong>).</span></li>
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>La editorial se elige de un <code>&lt;select&gt;</code> cargado desde la tabla <strong>publicadores</strong>.</span></li>
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>El precio no puede ser negativo; se valida tanto en el navegador como en PHP.</span></li>
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>La fecha de publicación y el contrato son obligatorios porque las columnas no admiten nulos.</span></li>
            </ul>
        </div>

        <div class="info-card">
            <h3><i class="bi bi-tags me-1" aria-hidden="true"></i> Categorías disponibles</h3>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach (Titulo::TIPOS as $valor => $etiqueta): ?>
                    <span class="badge <?= e(tipo_clase($valor)) ?>"><?= e($etiqueta) ?></span>
                <?php endforeach; ?>
            </div>
            <p class="form-text mt-3 mb-0">Las categorías están definidas en la constante <code>Titulo::TIPOS</code>.</p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
