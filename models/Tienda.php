<?php

declare(strict_types=1);

namespace BookManager\Models;

use PDOException;
use RuntimeException;

/**
 * ============================================================
 *  Tienda · CRUD de la red de distribución
 * ============================================================
 *  Columnas reales de la tabla `tiendas` (esquema dblibreria):
 *    id_tienda, nombre_tienda, direcc_tienda, ciudad,
 *    estado, pais, cod_postal, terminos
 *
 *  Todas las consultas utilizan sentencias preparadas para
 *  evitar inyección SQL.
 */
class Tienda extends Model
{
    /** Términos de pago admitidos (columna `terminos` VARCHAR(6)). */
    public const TERMINOS = ['Net 30', 'Net 60', 'Net 90'];

    private string $idTienda = '';
    private string $nombreTienda = '';
    private string $direccTienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = 'USA';
    private string $codPostal = '';
    private string $terminos = 'Net 30';

    /* --------------------------------------------------------
     * Propiedades (getters)
     * ------------------------------------------------------ */
    public function getIdTienda(): string
    {
        return $this->idTienda;
    }

    public function getNombreTienda(): string
    {
        return $this->nombreTienda;
    }

    public function getDireccTienda(): string
    {
        return $this->direccTienda;
    }

    public function getCiudad(): string
    {
        return $this->ciudad;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function getPais(): string
    {
        return $this->pais;
    }

    public function getCodPostal(): string
    {
        return $this->codPostal;
    }

    public function getTerminos(): string
    {
        return $this->terminos;
    }

    /**
     * Carga los datos de un arreglo en las propiedades del objeto.
     */
    public function cargar(array $datos): void
    {
        $this->idTienda     = strtoupper(trim((string) ($datos['id_tienda'] ?? '')));
        $this->nombreTienda = trim((string) ($datos['nombre_tienda'] ?? ''));
        $this->direccTienda = trim((string) ($datos['direcc_tienda'] ?? ''));
        $this->ciudad       = trim((string) ($datos['ciudad'] ?? ''));
        $this->estado       = strtoupper(trim((string) ($datos['estado'] ?? '')));
        $this->codPostal    = trim((string) ($datos['cod_postal'] ?? ''));

        $pais = strtoupper(trim((string) ($datos['pais'] ?? '')));
        $this->pais = $pais !== '' ? $pais : 'USA';

        $terminos = trim((string) ($datos['terminos'] ?? ''));
        $this->terminos = $terminos !== '' ? $terminos : 'Net 30';
    }

    /**
     * Devuelve el objeto como arreglo (útil para precargar formularios).
     *
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'id_tienda'     => $this->idTienda,
            'nombre_tienda' => $this->nombreTienda,
            'direcc_tienda' => $this->direccTienda,
            'ciudad'        => $this->ciudad,
            'estado'        => $this->estado,
            'pais'          => $this->pais,
            'cod_postal'    => $this->codPostal,
            'terminos'      => $this->terminos,
        ];
    }

    /* --------------------------------------------------------
     * Lectura
     * ------------------------------------------------------ */

    /**
     * Listado con búsqueda y paginación.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(string $buscar = '', int $limite = 0, int $offset = 0): array
    {
        $sql = 'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                  FROM tiendas';

        $parametros = [];

        if ($buscar !== '') {
            $sql .= ' WHERE id_tienda LIKE :b1
                        OR nombre_tienda LIKE :b2
                        OR ciudad LIKE :b3
                        OR estado LIKE :b4';

            $termino = '%' . $buscar . '%';
            $parametros = [
                ':b1' => $termino,
                ':b2' => $termino,
                ':b3' => $termino,
                ':b4' => $termino,
            ];
        }

        $sql .= ' ORDER BY nombre_tienda ASC';

        if ($limite > 0) {
            // LIMIT y OFFSET se interpolan como enteros ya validados.
            $sql .= ' LIMIT ' . max(0, $limite) . ' OFFSET ' . max(0, $offset);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    /**
     * Total de registros que coinciden con la búsqueda (para paginar).
     */
    public function countAll(string $buscar = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM tiendas';
        $parametros = [];

        if ($buscar !== '') {
            $sql .= ' WHERE id_tienda LIKE :b1
                        OR nombre_tienda LIKE :b2
                        OR ciudad LIKE :b3
                        OR estado LIKE :b4';

            $termino = '%' . $buscar . '%';
            $parametros = [
                ':b1' => $termino,
                ':b2' => $termino,
                ':b3' => $termino,
                ':b4' => $termino,
            ];
        }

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
            'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
               FROM tiendas
              WHERE id_tienda = :id
              LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $tienda = $stmt->fetch();

        return $tienda !== false ? $tienda : null;
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM tiendas WHERE id_tienda = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Cantidad de ciudades distintas con al menos una tienda.
     */
    public function totalCiudades(): int
    {
        return (int) $this->db->query(
            "SELECT COUNT(DISTINCT ciudad) FROM tiendas WHERE ciudad IS NOT NULL AND ciudad <> ''"
        )->fetchColumn();
    }

    /* --------------------------------------------------------
     * Escritura
     * ------------------------------------------------------ */

    /**
     * Inserta una nueva tienda.
     *
     * @throws RuntimeException si el código ya existe.
     */
    public function create(array $datos): bool
    {
        $this->cargar($datos);

        $sql = 'INSERT INTO tiendas
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)';

        try {
            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':id_tienda'     => $this->idTienda,
                ':nombre_tienda' => $this->nombreTienda,
                ':direcc_tienda' => $this->direccTienda,
                ':ciudad'        => $this->ciudad,
                ':estado'        => $this->estado,
                ':pais'          => $this->pais,
                ':cod_postal'    => $this->codPostal,
                ':terminos'      => $this->terminos,
            ]);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw new RuntimeException('Ya existe una tienda con el código ' . $this->idTienda . '.');
            }

            throw $e;
        }
    }

    /**
     * Actualiza una tienda existente (el código no se modifica).
     */
    public function update(string $id, array $datos): bool
    {
        $this->cargar($datos);
        $this->idTienda = $id;

        $sql = 'UPDATE tiendas
                   SET nombre_tienda = :nombre_tienda,
                       direcc_tienda = :direcc_tienda,
                       ciudad        = :ciudad,
                       estado        = :estado,
                       pais          = :pais,
                       cod_postal    = :cod_postal,
                       terminos      = :terminos
                 WHERE id_tienda     = :id_tienda';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre_tienda' => $this->nombreTienda,
            ':direcc_tienda' => $this->direccTienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->codPostal,
            ':terminos'      => $this->terminos,
            ':id_tienda'     => $id,
        ]);
    }

    /**
     * Elimina una tienda por su código.
     */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /* --------------------------------------------------------
     * Validación
     * ------------------------------------------------------ */

    /**
     * Valida los datos recibidos y devuelve los errores encontrados.
     *
     * @return array<string, string> campo => mensaje
     */
    public function validar(array $datos, bool $esEdicion = false): array
    {
        $errores = [];
        $this->cargar($datos);

        /* Código -------------------------------------------------- */
        if ($this->idTienda === '') {
            $errores['id_tienda'] = 'El código de la tienda es obligatorio.';
        } elseif (!preg_match('/^[A-Z0-9]{4}$/', $this->idTienda)) {
            $errores['id_tienda'] = 'El código debe tener exactamente 4 caracteres alfanuméricos (ej. 8042).';
        } elseif (!$esEdicion && $this->existe($this->idTienda)) {
            $errores['id_tienda'] = 'Ya existe una tienda con ese código.';
        }

        /* Nombre -------------------------------------------------- */
        if ($this->nombreTienda === '') {
            $errores['nombre_tienda'] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (mb_strlen($this->nombreTienda) > 40) {
            $errores['nombre_tienda'] = 'El nombre no puede superar los 40 caracteres.';
        }

        /* Dirección ----------------------------------------------- */
        if (mb_strlen($this->direccTienda) > 40) {
            $errores['direcc_tienda'] = 'La dirección no puede superar los 40 caracteres.';
        }

        /* Ciudad -------------------------------------------------- */
        if (mb_strlen($this->ciudad) > 15) {
            $errores['ciudad'] = 'La ciudad no puede superar los 15 caracteres.';
        }

        /* Estado -------------------------------------------------- */
        if ($this->estado !== '' && !preg_match('/^[A-Z]{2}$/', $this->estado)) {
            $errores['estado'] = 'El estado debe tener 2 letras (ej. CA).';
        }

        /* País ---------------------------------------------------- */
        if (!preg_match('/^[A-Z]{3}$/', $this->pais)) {
            $errores['pais'] = 'El país debe tener 3 letras (ej. USA, MEX).';
        }

        /* Código postal ------------------------------------------- */
        if ($this->codPostal !== '' && !preg_match('/^\d{5}$/', $this->codPostal)) {
            $errores['cod_postal'] = 'El código postal debe contener 5 dígitos.';
        }

        /* Términos ------------------------------------------------ */
        if (!in_array($this->terminos, self::TERMINOS, true)) {
            $errores['terminos'] = 'Selecciona un término de pago válido.';
        }

        return $errores;
    }
}
