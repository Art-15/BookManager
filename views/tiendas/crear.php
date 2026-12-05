<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

use BookManager\Models\Tienda;

$tiendaModel = new Tienda($db);

$errores = [];
$datos = [
    'id_tienda'     => '',
    'nombre_tienda' => '',
    'direcc_tienda' => '',
    'ciudad'        => '',
    'estado'        => '',
    'pais'          => 'USA',
    'cod_postal'    => '',
    'terminos'      => 'Net 30',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $datos   = $_POST;
    $errores = $tiendaModel->validar($datos);

    if ($errores === []) {
        try {
            $tiendaModel->create($datos);

            flash('success', 'La tienda “' . trim((string) ($datos['nombre_tienda'] ?? '')) . '” se registró correctamente.');
            redirect('views/tiendas/index.php');
        } catch (RuntimeException $e) {
            $errores['general'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log('[BookManager] Error al crear tienda: ' . $e->getMessage());
            $errores['general'] = 'No se pudo guardar la tienda. Inténtalo de nuevo.';
        }
    }
}

$pageTitle    = 'Nueva tienda';
$activeMenu   = 'tiendas';
$pageSubtitle = 'Registra un nuevo punto de venta en la red de distribución.';

$esEdicion = false;
$accion    = url('views/tiendas/crear.php');

require __DIR__ . '/../../includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>

    <div class="col-lg-4">
        <div class="info-card mb-4">
            <h3><i class="bi bi-info-circle me-1" aria-hidden="true"></i> Antes de guardar</h3>
            <ul class="tip-list">
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>El código debe ser único y tener exactamente 4 caracteres (por ejemplo <strong>8042</strong>).</span></li>
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>El nombre de la tienda es obligatorio y admite hasta 40 caracteres.</span></li>
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>El estado se escribe con dos letras (CA, OR, WA…) y el país con tres (USA, MEX).</span></li>
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Los términos de pago se eligen de la lista: Net 30, Net 60 o Net 90.</span></li>
                <li><i class="bi bi-shield-check" aria-hidden="true"></i><span>Los datos se guardan con una sentencia preparada (PDO) para prevenir inyección SQL.</span></li>
            </ul>
        </div>

        <div class="info-card">
            <h3><i class="bi bi-diagram-3 me-1" aria-hidden="true"></i> Flujo del CRUD</h3>
            <p class="cell-muted mb-3">Cada operación pasa por la clase <code>Tienda</code>, que valida y ejecuta la consulta.</p>
            <ol class="small text-secondary mb-0 ps-3">
                <li class="mb-2">Validación en PHP.</li>
                <li class="mb-2">Sentencia preparada con parámetros.</li>
                <li class="mb-2">Redirección con mensaje flash.</li>
            </ol>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
