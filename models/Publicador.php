<?php

declare(strict_types=1);

namespace BookManager\Models;

/**
 * Modelo de la tabla `publicadores` (editoriales).
 *
 * Columnas reales: id_pub, nombre_pub, ciudad, estado.
 */
class Publicador extends Model
{
    /**
     * Listado completo de editoriales ordenado por nombre.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id_pub, nombre_pub, ciudad, estado
               FROM publicadores
              ORDER BY nombre_pub ASC'
        );

        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_pub, nombre_pub, ciudad, estado
               FROM publicadores
              WHERE id_pub = :id
              LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $publicador = $stmt->fetch();

        return $publicador !== false ? $publicador : null;
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM publicadores')->fetchColumn();
    }
}
