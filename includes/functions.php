<?php

declare(strict_types=1);

/**
 * ============================================================
 *  Funciones auxiliares de la aplicación
 * ============================================================
 */

/**
 * Escapa texto para mostrarlo de forma segura en HTML.
 */
function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Construye una URL absoluta (relativa a la raíz del proyecto).
 */
function url(string $ruta = ''): string
{
    return BASE_URL . '/' . ltrim($ruta, '/');
}

/**
 * URL de un archivo dentro de /assets.
 */
function asset(string $ruta): string
{
    return url('assets/' . ltrim($ruta, '/'));
}

/**
 * Redirige y detiene la ejecución.
 */
function redirect(string $ruta): never
{
    $destino = preg_match('#^https?://#i', $ruta) ? $ruta : url($ruta);

    header('Location: ' . $destino);
    exit;
}

/**
 * Guarda un mensaje flash para mostrarlo en la siguiente petición.
 *
 * @param string $tipo success | danger | warning | info
 */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'][] = [
        'tipo'    => $tipo,
        'mensaje' => $mensaje,
    ];
}

/**
 * Recupera y limpia los mensajes flash pendientes.
 *
 * @return array<int, array{tipo: string, mensaje: string}>
 */
function flashes(): array
{
    $pendientes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return $pendientes;
}

/**
 * Token CSRF de la sesión actual.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

/**
 * Campo oculto con el token CSRF.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Valida el token CSRF enviado por POST. Detiene la ejecución si no coincide.
 */
function csrf_verify(): void
{
    $enviado  = $_POST['csrf_token'] ?? '';
    $esperado = $_SESSION['csrf_token'] ?? '';

    if (!is_string($enviado) || $esperado === '' || !hash_equals($esperado, $enviado)) {
        http_response_code(419);
        exit('La sesión expiró o el formulario no es válido. Vuelve atrás y recarga la página.');
    }
}

/**
 * Devuelve el valor de un campo del formulario ya escapado.
 */
function old(array $datos, string $campo, mixed $defecto = ''): string
{
    return e($datos[$campo] ?? $defecto);
}

/**
 * Formatea un número como precio.
 */
function money(mixed $valor, string $simbolo = '$'): string
{
    if ($valor === null || $valor === '') {
        return '—';
    }

    return $simbolo . number_format((float) $valor, 2, '.', ',');
}

/**
 * Formatea una fecha para mostrarla.
 */
function fecha(mixed $fecha, string $formato = 'd/m/Y'): string
{
    if (empty($fecha)) {
        return '—';
    }

    $timestamp = strtotime((string) $fecha);

    return $timestamp !== false ? date($formato, $timestamp) : '—';
}

/**
 * Marca un <option> como seleccionado.
 */
function selected(mixed $valor, mixed $actual): string
{
    return (string) $valor === (string) $actual ? 'selected' : '';
}

/**
 * Etiqueta legible para un tipo de título.
 */
function tipo_etiqueta(string $tipo): string
{
    return \BookManager\Models\Titulo::TIPOS[$tipo] ?? ucfirst(str_replace('_', ' ', $tipo));
}

/**
 * Clase de Bootstrap para el badge de un tipo de título.
 */
function tipo_clase(string $tipo): string
{
    return match ($tipo) {
        'business'     => 'text-bg-primary',
        'mod_cook'     => 'text-bg-warning',
        'popular_comp' => 'text-bg-info',
        'psychology'   => 'text-bg-success',
        'trad_cook'    => 'text-bg-secondary',
        'UNDECIDED'    => 'text-bg-light border',
        default        => 'text-bg-light border',
    };
}

/**
 * Conserva los parámetros actuales de la URL cambiando solo los indicados.
 * Se usa en la paginación y en los filtros.
 */
function query_url(array $cambios = []): string
{
    $parametros = $_GET;

    foreach ($cambios as $clave => $valor) {
        if ($valor === null || $valor === '') {
            unset($parametros[$clave]);
        } else {
            $parametros[$clave] = $valor;
        }
    }

    $cadena = http_build_query($parametros);

    return $cadena !== '' ? '?' . $cadena : '';
}
