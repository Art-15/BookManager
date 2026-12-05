<?php

declare(strict_types=1);

namespace BookManager\Models;

use DateTimeImmutable;
use PDOException;
use RuntimeException;

/**
 * ============================================================
 *  Titulo · CRUD del inventario de libros
 * ============================================================
 *  Columnas reales de la tabla `titulos` (esquema dblibreria):
 *    id_titulo, titulo, tipo, id_pub, precio, avance,
 *    total_ventas, notas, fecha_pub, contrato
 *
 *  Incluye la carga del <select> de editoriales exigida por
 *  el proyecto (método getPublicadores()).
 */
class Titulo extends Model
{
    /** Tipos reales almacenados en la columna `tipo` y su etiqueta. */
    public const TIPOS = [
        'business'      => 'Negocios',
        'mod_cook'      => 'Moda y cocina',
        'popular_comp'  => 'Computación popular',
        'psychology'    => 'Psicología',
        'trad_cook'     => 'Tradición culinaria',
        'UNDECIDED'     => 'Sin clasificar',
    ];

    /** Valores admitidos en la columna `contrato`. */
    public const CONTRATOS = [
        '1' => 'Sí, contrato firmado',
        '0' => 'No, sin contrato',
    ];

    private string $idTitulo = '';
    private string $titulo = '';
    private string $tipo = 'business';
    private ?string $idPub = null;
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $totalVentas = null;
    private string $notas = '';
    private ?string $fechaPub = null;
    private string $contrato = '1';

    /* --------------------------------------------------------
     * Getters
     * ------------------------------------------------------ */
    public function getIdTitulo(): string
    {
        return $this->idTitulo;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function getIdPub(): ?string
    {
        return $this->idPub;
    }

    public function getPrecio(): ?float
    {
        return $this->precio;
    }

    public function getAvance(): ?float
    {
        return $this->avance;
    }

    public function getTotalVentas(): ?int
    {
        return $this->totalVentas;
    }

    public function getNotas(): string
    {
        return $this->notas;
    }

    public function getFechaPub(): ?string
    {
        return $this->fechaPub;
    }

    public function getContrato(): string
    {
        return $this->contrato;
    }

    /**
     * Carga los datos de un arreglo en las propiedades del objeto.
     */
    public function cargar(array $datos): void
    {
        $this->idTitulo = strtoupper(trim((string) ($datos['id_titulo'] ?? '')));
        $this->titulo   = trim((string) ($datos['titulo'] ?? ''));
        $this->tipo     = trim((string) ($datos['tipo'] ?? ''));

        $idPub = strtoupper(trim((string) ($datos['id_pub'] ?? '')));
        $this->idPub = $idPub !== '' ? $idPub : null;

        $this->precio      = self::aNumero($datos['precio'] ?? null);
        $this->avance      = self::aNumero($datos['avance'] ?? null);

        $ventas = trim((string) ($datos['total_ventas'] ?? ''));
        $this->totalVentas = ($ventas !== '' && ctype_digit($ventas)) ? (int) $ventas : null;

        $this->notas = trim((string) ($datos['notas'] ?? ''));

        $fecha = trim((string) ($datos['fecha_pub'] ?? ''));
        $this->fechaPub = $fecha !== '' ? $fecha : null;

        $contrato = trim((string) ($datos['contrato'] ?? ''));
        $this->contrato = $contrato !== '' ? $contrato : '1';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id_titulo'    => $this->idTitulo,
            'titulo'       => $this->titulo,
            'tipo'         => $this->tipo,
            'id_pub'       => $this->idPub ?? '',
            'precio'       => $this->precio !== null ? number_format($this->precio, 2, '.', '') : '',
            'avance'       => $this->avance !== null ? number_format($this->avance, 2, '.', '') : '',
            'total_ventas' => $this->totalVentas !== null ? (string) $this->totalVentas : '',
            'notas'        => $this->notas,
            'fecha_pub'    => $this->fechaPub ?? '',
            'contrato'     => $this->contrato,
        ];
    }

    /* --------------------------------------------------------
     * Lectura
     * ------------------------------------------------------ */

    /**
     * Listado con búsqueda, filtros y paginación.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(
        string $buscar = '',
        string $tipo = '',
        string $idPub = '',
        int $limite = 0,
        int $offset = 0
    ): array {
        [$where, $parametros] = $this->filtros($buscar, $tipo, $idPub);

        $sql = 'SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, t.avance,
                       t.total_ventas, t.notas, t.fecha_pub, t.contrato,
                       p.nombre_pub
                  FROM titulos t
                  LEFT JOIN publicadores p ON p.id_pub = t.id_pub'
            . $where
            . ' ORDER BY t.titulo ASC';

        if ($limite > 0) {
            $sql .= ' LIMIT ' . max(0, $limite) . ' OFFSET ' . max(0, $offset);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    /**
     * Total de registros que coinciden con los filtros.
     */
    public function countAll(string $buscar = '', string $tipo = '', string $idPub = ''): int
    {
        [$where, $parametros] = $this->filtros($buscar, $tipo, $idPub);

        $sql = 'SELECT COUNT(*)
                  FROM titulos t
                  LEFT JOIN publicadores p ON p.id_pub = t.id_pub'
            . $where;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);

        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, t.avance,
                    t.total_ventas, t.notas, t.fecha_pub, t.contrato,
                    p.nombre_pub
               FROM titulos t
               LEFT JOIN publicadores p ON p.id_pub = t.id_pub
              WHERE t.id_titulo = :id
              LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $titulo = $stmt->fetch();

        return $titulo !== false ? $titulo : null;
    }

    /**
     * REQUISITO DEL PROYECTO: editoriales para el <select> id_pub.
     *
     * @return array<int, array{id_pub: string, nombre_pub: string}>
     */
    public function getPublicadores(): array
    {
        $stmt = $this->db->query(
            'SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC'
        );

        return $stmt->fetchAll();
    }

    /**
     * Listado de tipos válidos (para el <select> de categorías).
     *
     * @return array<string, string>
     */
    public static function getTipos(): array
    {
        return self::TIPOS;
    }

    public function existe(string $id, ?string $excepto = null): bool
    {
        $sql = 'SELECT 1 FROM titulos WHERE id_titulo = :id';
        $parametros = [':id' => $id];

        if ($excepto !== null) {
            $sql .= ' AND id_titulo <> :excepto';
            $parametros[':excepto'] = $excepto;
        }

        $stmt = $this->db->prepare($sql . ' LIMIT 1');
        $stmt->execute($parametros);

        return (bool) $stmt->fetchColumn();
    }

    public function publicadorExiste(string $idPub): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM publicadores WHERE id_pub = :id LIMIT 1');
        $stmt->execute([':id' => $idPub]);

        return (bool) $stmt->fetchColumn();
    }

    /* --------------------------------------------------------
     * Estadísticas del dashboard
     * ------------------------------------------------------ */

    /**
     * @return array<string, mixed>
     */
    public function getEstadisticas(): array
    {
        $total    = (int) $this->db->query('SELECT COUNT(*) FROM titulos')->fetchColumn();
        $valor    = (float) $this->db->query('SELECT COALESCE(SUM(precio), 0) FROM titulos')->fetchColumn();
        $promedio = (float) $this->db->query('SELECT COALESCE(AVG(precio), 0) FROM titulos')->fetchColumn();
        $conPrecio = (int) $this->db->query('SELECT COUNT(*) FROM titulos WHERE precio IS NOT NULL')->fetchColumn();

        $porTipo = $this->db->query(
            'SELECT tipo, COUNT(*) AS total, COALESCE(AVG(precio), 0) AS promedio
               FROM titulos
              GROUP BY tipo
              ORDER BY total DESC, tipo ASC'
        )->fetchAll();

        return [
            'total'      => $total,
            'valor'      => $valor,
            'promedio'   => $promedio,
            'con_precio' => $conPrecio,
            'sin_precio' => $total - $conPrecio,
            'por_tipo'   => $porTipo,
        ];
    }

    /**
     * Títulos con el precio más alto.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMasCaros(int $limite = 5): array
    {
        $sql = 'SELECT t.id_titulo, t.titulo, t.tipo, t.precio, p.nombre_pub
                  FROM titulos t
                  LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                 WHERE t.precio IS NOT NULL
                 ORDER BY t.precio DESC
                 LIMIT ' . max(1, $limite);

        return $this->db->query($sql)->fetchAll();
    }

    /* --------------------------------------------------------
     * Escritura
     * ------------------------------------------------------ */

    /**
     * @throws RuntimeException si el código ya existe.
     */
    public function create(array $datos): bool
    {
        $this->cargar($datos);

        $sql = 'INSERT INTO titulos
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                    (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)';

        try {
            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':id_titulo'    => $this->idTitulo,
                ':titulo'       => $this->titulo,
                ':tipo'         => $this->tipo,
                ':id_pub'       => $this->idPub,
                ':precio'       => $this->precio,
                ':avance'       => $this->avance,
                ':total_ventas' => $this->totalVentas,
                ':notas'        => $this->notas,
                ':fecha_pub'    => $this->fechaPub,
                ':contrato'     => $this->contrato,
            ]);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw new RuntimeException('Ya existe un título con el código ' . $this->idTitulo . '.');
            }

            throw $e;
        }
    }

    /**
     * Actualiza un título existente (el código no se modifica).
     */
    public function update(string $id, array $datos): bool
    {
        $this->cargar($datos);
        $this->idTitulo = $id;

        $sql = 'UPDATE titulos
                   SET titulo       = :titulo,
                       tipo         = :tipo,
                       id_pub       = :id_pub,
                       precio       = :precio,
                       avance       = :avance,
                       total_ventas = :total_ventas,
                       notas        = :notas,
                       fecha_pub    = :fecha_pub,
                       contrato     = :contrato
                 WHERE id_titulo    = :id_titulo';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->idPub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->totalVentas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fechaPub,
            ':contrato'     => $this->contrato,
            ':id_titulo'    => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /* --------------------------------------------------------
     * Validación
     * ------------------------------------------------------ */

    /**
     * @return array<string, string> campo => mensaje
     */
    public function validar(array $datos, bool $esEdicion = false): array
    {
        $errores = [];
        $this->cargar($datos);

        /* Código (VARCHAR 6) -------------------------------------- */
        if ($this->idTitulo === '') {
            $errores['id_titulo'] = 'El código del título es obligatorio.';
        } elseif (!preg_match('/^[A-Z0-9_-]{1,6}$/', $this->idTitulo)) {
            $errores['id_titulo'] = 'Usa hasta 6 caracteres: letras, números, guion o guion bajo (ej. BU1032).';
        } elseif (!$esEdicion && $this->existe($this->idTitulo)) {
            $errores['id_titulo'] = 'Ya existe un título con ese código.';
        }

        /* Título (VARCHAR 60) ------------------------------------- */
        if ($this->titulo === '') {
            $errores['titulo'] = 'El nombre del título es obligatorio.';
        } elseif (mb_strlen($this->titulo) > 60) {
            $errores['titulo'] = 'El título no puede superar los 60 caracteres.';
        }

        /* Tipo ---------------------------------------------------- */
        if (!array_key_exists($this->tipo, self::TIPOS)) {
            $errores['tipo'] = 'Selecciona una categoría válida.';
        }

        /* Editorial ----------------------------------------------- */
        if ($this->idPub === null) {
            $errores['id_pub'] = 'Selecciona una editorial.';
        } elseif (!$this->publicadorExiste($this->idPub)) {
            $errores['id_pub'] = 'La editorial seleccionada no existe.';
        }

        /* Precio -------------------------------------------------- */
        $precioTexto = trim((string) ($datos['precio'] ?? ''));

        if ($precioTexto === '') {
            $errores['precio'] = 'El precio es obligatorio.';
        } elseif (!is_numeric(str_replace(',', '.', $precioTexto))) {
            $errores['precio'] = 'El precio debe ser un número.';
        } elseif ((float) str_replace(',', '.', $precioTexto) < 0) {
            $errores['precio'] = 'El precio no puede ser negativo.';
        } elseif ((float) str_replace(',', '.', $precioTexto) > 99999999.99) {
            $errores['precio'] = 'El precio es demasiado alto.';
        }

        /* Avance -------------------------------------------------- */
        $avanceTexto = trim((string) ($datos['avance'] ?? ''));

        if ($avanceTexto !== '') {
            if (!is_numeric(str_replace(',', '.', $avanceTexto))) {
                $errores['avance'] = 'El avance debe ser un número.';
            } elseif ((float) str_replace(',', '.', $avanceTexto) < 0) {
                $errores['avance'] = 'El avance no puede ser negativo.';
            }
        }

        /* Total de ventas ----------------------------------------- */
        $ventasTexto = trim((string) ($datos['total_ventas'] ?? ''));

        if ($ventasTexto !== '') {
            if (!ctype_digit($ventasTexto)) {
                $errores['total_ventas'] = 'El total de ventas debe ser un número entero.';
            } elseif ((int) $ventasTexto > 2147483647) {
                $errores['total_ventas'] = 'El total de ventas es demasiado alto.';
            }
        }

        /* Fecha de publicación (DATETIME NOT NULL) ---------------- */
        if ($this->fechaPub === null) {
            $errores['fecha_pub'] = 'La fecha de publicación es obligatoria.';
        } else {
            $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $this->fechaPub);
            $erroresFecha = DateTimeImmutable::getLastErrors();

            $fechaValida = $fecha instanceof DateTimeImmutable
                && ($erroresFecha === false
                    || ($erroresFecha['warning_count'] === 0 && $erroresFecha['error_count'] === 0));

            if (!$fechaValida) {
                $errores['fecha_pub'] = 'La fecha de publicación no es válida.';
            }
        }

        /* Contrato ------------------------------------------------ */
        if (!array_key_exists($this->contrato, self::CONTRATOS)) {
            $errores['contrato'] = 'Indica si el título tiene contrato.';
        }

        /* Notas (VARCHAR 255) ------------------------------------- */
        if (mb_strlen($this->notas) > 255) {
            $errores['notas'] = 'Las notas no pueden superar los 255 caracteres.';
        }

        return $errores;
    }

    /* --------------------------------------------------------
     * Utilidades internas
     * ------------------------------------------------------ */

    /**
     * Construye el WHERE y los parámetros compartidos por getAll/countAll.
     *
     * @return array{0: string, 1: array<string, string>}
     */
    private function filtros(string $buscar, string $tipo, string $idPub): array
    {
        $condiciones = [];
        $parametros  = [];

        if ($buscar !== '') {
            $condiciones[] = '(t.id_titulo LIKE :b1 OR t.titulo LIKE :b2 OR p.nombre_pub LIKE :b3)';

            $termino = '%' . $buscar . '%';
            $parametros[':b1'] = $termino;
            $parametros[':b2'] = $termino;
            $parametros[':b3'] = $termino;
        }

        if ($tipo !== '' && array_key_exists($tipo, self::TIPOS)) {
            $condiciones[] = 't.tipo = :tipo';
            $parametros[':tipo'] = $tipo;
        }

        if ($idPub !== '') {
            $condiciones[] = 't.id_pub = :id_pub';
            $parametros[':id_pub'] = $idPub;
        }

        $where = $condiciones !== [] ? ' WHERE ' . implode(' AND ', $condiciones) : '';

        return [$where, $parametros];
    }

    /**
     * Convierte un valor de formulario a float (acepta coma decimal).
     */
    private static function aNumero(mixed $valor): ?float
    {
        if ($valor === null) {
            return null;
        }

        $texto = trim((string) $valor);

        if ($texto === '') {
            return null;
        }

        $texto = str_replace(',', '.', $texto);

        return is_numeric($texto) ? (float) $texto : null;
    }
}
