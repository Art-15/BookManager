<?php

declare(strict_types=1);

/**
 * Formulario reutilizable para crear y editar títulos.
 *
 * Variables esperadas:
 * @var array<string, mixed>  $datos
 * @var array<string, string> $errores
 * @var array<int, array<string, mixed>> $publicadores
 * @var bool                  $esEdicion
 * @var string                $accion
 */

use BookManager\Models\Titulo;

$datos        = $datos ?? [];
$errores      = $errores ?? [];
$publicadores = $publicadores ?? [];
$esEdicion    = $esEdicion ?? false;
$accion       = $accion ?? 'crear.php';

$fechaValor = trim((string) ($datos['fecha_pub'] ?? ''));

if ($fechaValor === '') {
    $fechaValor = date('Y-m-d');
} elseif (strlen($fechaValor) > 10) {
    $fechaValor = substr($fechaValor, 0, 10);
}

$contratoActual = (string) ($datos['contrato'] ?? '1');
?>
<div class="card form-card">
    <div class="card-body">

        <?php if (isset($errores['general'])): ?>
            <div class="alert alert-danger d-flex gap-2" role="alert">
                <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
                <div><?= e($errores['general']) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($publicadores === []): ?>
            <div class="alert alert-warning d-flex gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                <div>No hay editoriales registradas en la tabla <code>publicadores</code>. Importa los datos de ejemplo antes de crear títulos.</div>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= e($accion) ?>" class="row g-3" autocomplete="off">
            <?= csrf_field() ?>

            <div class="col-12">
                <h2 class="form-section-title">Identificación</h2>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="id_titulo">
                    Código <span class="required-mark">*</span>
                </label>
                <input class="form-control <?= isset($errores['id_titulo']) ? 'is-invalid' : '' ?>"
                       type="text" id="id_titulo" name="id_titulo" value="<?= old($datos, 'id_titulo') ?>"
                       maxlength="6" pattern="[A-Za-z0-9_\-]{1,6}"
                       placeholder="BU1032" required data-uppercase
                       <?= $esEdicion ? 'readonly' : '' ?>>
                <?php if (isset($errores['id_titulo'])): ?>
                    <div class="invalid-feedback"><?= e($errores['id_titulo']) ?></div>
                <?php else: ?>
                    <div class="form-text">Hasta 6 caracteres. <?= $esEdicion ? 'No se puede modificar.' : 'Ejemplo: BU1032.' ?></div>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <label class="form-label" for="titulo">
                    Nombre del título <span class="required-mark">*</span>
                </label>
                <input class="form-control <?= isset($errores['titulo']) ? 'is-invalid' : '' ?>"
                       type="text" id="titulo" name="titulo" value="<?= old($datos, 'titulo') ?>"
                       maxlength="60" placeholder="Ej. The Busy Executive's Database Guide" required>
                <?php if (isset($errores['titulo'])): ?>
                    <div class="invalid-feedback"><?= e($errores['titulo']) ?></div>
                <?php else: ?>
                    <div class="form-text">Máximo 60 caracteres (límite de la columna).</div>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="tipo">
                    Categoría <span class="required-mark">*</span>
                </label>
                <select class="form-select <?= isset($errores['tipo']) ? 'is-invalid' : '' ?>"
                        id="tipo" name="tipo" required>
                    <option value="">Selecciona una categoría…</option>
                    <?php foreach (Titulo::TIPOS as $valor => $etiqueta): ?>
                        <option value="<?= e($valor) ?>" <?= selected($valor, $datos['tipo'] ?? '') ?>>
                            <?= e($etiqueta) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errores['tipo'])): ?>
                    <div class="invalid-feedback"><?= e($errores['tipo']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="id_pub">
                    Editorial <span class="required-mark">*</span>
                </label>
                <select class="form-select <?= isset($errores['id_pub']) ? 'is-invalid' : '' ?>"
                        id="id_pub" name="id_pub" required <?= $publicadores === [] ? 'disabled' : '' ?>>
                    <option value="">Selecciona una editorial…</option>
                    <?php foreach ($publicadores as $publicador): ?>
                        <option value="<?= e($publicador['id_pub']) ?>" <?= selected($publicador['id_pub'], $datos['id_pub'] ?? '') ?>>
                            <?= e($publicador['nombre_pub']) ?> (<?= e($publicador['id_pub']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errores['id_pub'])): ?>
                    <div class="invalid-feedback"><?= e($errores['id_pub']) ?></div>
                <?php else: ?>
                    <div class="form-text">Se carga desde la tabla <code>publicadores</code>.</div>
                <?php endif; ?>
            </div>

            <div class="col-12 pt-2">
                <h2 class="form-section-title">Datos comerciales</h2>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="precio">
                    Precio <span class="required-mark">*</span>
                </label>
                <div class="input-group has-validation">
                    <span class="input-group-text bg-white">$</span>
                    <input class="form-control <?= isset($errores['precio']) ? 'is-invalid' : '' ?>"
                           type="number" id="precio" name="precio" value="<?= old($datos, 'precio') ?>"
                           min="0" max="99999999.99" step="0.01" placeholder="19.99" required>
                    <?php if (isset($errores['precio'])): ?>
                        <div class="invalid-feedback"><?= e($errores['precio']) ?></div>
                    <?php endif; ?>
                </div>
                <?php if (!isset($errores['precio'])): ?>
                    <div class="form-text">Debe ser mayor o igual a cero.</div>
                <?php endif; ?>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="avance">Avance</label>
                <div class="input-group has-validation">
                    <span class="input-group-text bg-white">$</span>
                    <input class="form-control <?= isset($errores['avance']) ? 'is-invalid' : '' ?>"
                           type="number" id="avance" name="avance" value="<?= old($datos, 'avance') ?>"
                           min="0" max="99999999.99" step="0.01" placeholder="0.00">
                    <?php if (isset($errores['avance'])): ?>
                        <div class="invalid-feedback"><?= e($errores['avance']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="total_ventas">Total de ventas</label>
                <input class="form-control <?= isset($errores['total_ventas']) ? 'is-invalid' : '' ?>"
                       type="number" id="total_ventas" name="total_ventas"
                       value="<?= old($datos, 'total_ventas') ?>" min="0" step="1" placeholder="0">
                <?php if (isset($errores['total_ventas'])): ?>
                    <div class="invalid-feedback"><?= e($errores['total_ventas']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="fecha_pub">
                    Fecha de publicación <span class="required-mark">*</span>
                </label>
                <input class="form-control <?= isset($errores['fecha_pub']) ? 'is-invalid' : '' ?>"
                       type="date" id="fecha_pub" name="fecha_pub" value="<?= e($fechaValor) ?>" required>
                <?php if (isset($errores['fecha_pub'])): ?>
                    <div class="invalid-feedback"><?= e($errores['fecha_pub']) ?></div>
                <?php else: ?>
                    <div class="form-text">Columna <code>DATETIME NOT NULL</code>: se guarda a medianoche.</div>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="contrato">
                    Contrato <span class="required-mark">*</span>
                </label>
                <select class="form-select <?= isset($errores['contrato']) ? 'is-invalid' : '' ?>"
                        id="contrato" name="contrato" required>
                    <?php foreach (Titulo::CONTRATOS as $valor => $etiqueta): ?>
                        <option value="<?= e($valor) ?>" <?= selected($valor, $contratoActual) ?>><?= e($etiqueta) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errores['contrato'])): ?>
                    <div class="invalid-feedback"><?= e($errores['contrato']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label class="form-label" for="notas">Notas</label>
                <textarea class="form-control <?= isset($errores['notas']) ? 'is-invalid' : '' ?>"
                          id="notas" name="notas" rows="3" maxlength="255"
                          placeholder="Observaciones, edición, disponibilidad…"><?= old($datos, 'notas') ?></textarea>
                <?php if (isset($errores['notas'])): ?>
                    <div class="invalid-feedback"><?= e($errores['notas']) ?></div>
                <?php else: ?>
                    <div class="form-text">Opcional. Máximo 255 caracteres (límite de la columna).</div>
                <?php endif; ?>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2 pt-3 border-top mt-2">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    <?= $esEdicion ? 'Guardar cambios' : 'Registrar título' ?>
                </button>
                <a class="btn btn-outline-secondary" href="<?= url('views/titulos/index.php') ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
