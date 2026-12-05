<?php

declare(strict_types=1);

/**
 * Formulario reutilizable para crear y editar tiendas.
 *
 * Variables esperadas:
 * @var array<string, mixed>  $datos
 * @var array<string, string> $errores
 * @var bool                  $esEdicion
 * @var string                $accion
 */

use BookManager\Models\Tienda;

$datos     = $datos ?? [];
$errores   = $errores ?? [];
$esEdicion = $esEdicion ?? false;
$accion    = $accion ?? 'crear.php';

$paisActual     = strtoupper((string) ($datos['pais'] ?? 'USA'));
$terminosActual = (string) ($datos['terminos'] ?? 'Net 30');
?>
<div class="card form-card">
    <div class="card-body">

        <?php if (isset($errores['general'])): ?>
            <div class="alert alert-danger d-flex gap-2" role="alert">
                <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
                <div><?= e($errores['general']) ?></div>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= e($accion) ?>" class="row g-3" autocomplete="off">
            <?= csrf_field() ?>

            <div class="col-12">
                <h2 class="form-section-title">Identificación</h2>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="id_tienda">
                    Código <span class="required-mark">*</span>
                </label>
                <input class="form-control <?= isset($errores['id_tienda']) ? 'is-invalid' : '' ?>"
                       type="text" id="id_tienda" name="id_tienda" value="<?= old($datos, 'id_tienda') ?>"
                       maxlength="4" minlength="4" pattern="[A-Za-z0-9]{4}"
                       placeholder="8042" required data-uppercase
                       <?= $esEdicion ? 'readonly' : '' ?>>
                <?php if (isset($errores['id_tienda'])): ?>
                    <div class="invalid-feedback"><?= e($errores['id_tienda']) ?></div>
                <?php else: ?>
                    <div class="form-text">4 caracteres alfanuméricos. <?= $esEdicion ? 'No se puede modificar.' : 'Ejemplo: 8042.' ?></div>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <label class="form-label" for="nombre_tienda">
                    Nombre de la tienda <span class="required-mark">*</span>
                </label>
                <input class="form-control <?= isset($errores['nombre_tienda']) ? 'is-invalid' : '' ?>"
                       type="text" id="nombre_tienda" name="nombre_tienda"
                       value="<?= old($datos, 'nombre_tienda') ?>" maxlength="40"
                       placeholder="Ej. Bookbeat" required>
                <?php if (isset($errores['nombre_tienda'])): ?>
                    <div class="invalid-feedback"><?= e($errores['nombre_tienda']) ?></div>
                <?php else: ?>
                    <div class="form-text">Máximo 40 caracteres.</div>
                <?php endif; ?>
            </div>

            <div class="col-12 pt-2">
                <h2 class="form-section-title">Ubicación</h2>
            </div>

            <div class="col-12">
                <label class="form-label" for="direcc_tienda">Dirección</label>
                <input class="form-control <?= isset($errores['direcc_tienda']) ? 'is-invalid' : '' ?>"
                       type="text" id="direcc_tienda" name="direcc_tienda" value="<?= old($datos, 'direcc_tienda') ?>"
                       maxlength="40" placeholder="Calle y número">
                <?php if (isset($errores['direcc_tienda'])): ?>
                    <div class="invalid-feedback"><?= e($errores['direcc_tienda']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="ciudad">Ciudad</label>
                <input class="form-control <?= isset($errores['ciudad']) ? 'is-invalid' : '' ?>"
                       type="text" id="ciudad" name="ciudad" value="<?= old($datos, 'ciudad') ?>"
                       maxlength="15" placeholder="Ej. Portland">
                <?php if (isset($errores['ciudad'])): ?>
                    <div class="invalid-feedback"><?= e($errores['ciudad']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-4 col-md-2">
                <label class="form-label" for="estado">Estado</label>
                <input class="form-control <?= isset($errores['estado']) ? 'is-invalid' : '' ?>"
                       type="text" id="estado" name="estado" value="<?= old($datos, 'estado') ?>"
                       maxlength="2" pattern="[A-Za-z]{2}" placeholder="CA" data-uppercase>
                <?php if (isset($errores['estado'])): ?>
                    <div class="invalid-feedback"><?= e($errores['estado']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-4 col-md-2">
                <label class="form-label" for="pais">
                    País <span class="required-mark">*</span>
                </label>
                <input class="form-control <?= isset($errores['pais']) ? 'is-invalid' : '' ?>"
                       type="text" id="pais" name="pais" value="<?= e($paisActual) ?>"
                       maxlength="3" minlength="3" pattern="[A-Za-z]{3}" placeholder="USA"
                       required data-uppercase>
                <?php if (isset($errores['pais'])): ?>
                    <div class="invalid-feedback"><?= e($errores['pais']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-4 col-md-2">
                <label class="form-label" for="cod_postal">Código postal</label>
                <input class="form-control <?= isset($errores['cod_postal']) ? 'is-invalid' : '' ?>"
                       type="text" id="cod_postal" name="cod_postal" value="<?= old($datos, 'cod_postal') ?>"
                       maxlength="5" pattern="\d{5}" inputmode="numeric" placeholder="97205">
                <?php if (isset($errores['cod_postal'])): ?>
                    <div class="invalid-feedback"><?= e($errores['cod_postal']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label" for="terminos">
                    Términos <span class="required-mark">*</span>
                </label>
                <select class="form-select <?= isset($errores['terminos']) ? 'is-invalid' : '' ?>"
                        id="terminos" name="terminos" required>
                    <?php foreach (Tienda::TERMINOS as $termino): ?>
                        <option value="<?= e($termino) ?>" <?= selected($termino, $terminosActual) ?>><?= e($termino) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errores['terminos'])): ?>
                    <div class="invalid-feedback"><?= e($errores['terminos']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2 pt-3 border-top mt-2">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    <?= $esEdicion ? 'Guardar cambios' : 'Registrar tienda' ?>
                </button>
                <a class="btn btn-outline-secondary" href="<?= url('views/tiendas/index.php') ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
