<?php

declare(strict_types=1);

namespace BookManager\Models;

/**
 * Modelo base.
 *
 * Concentra la dependencia de la conexión PDO para que cada
 * modelo concreto (Tienda, Titulo, Publicador) la herede.
 */
abstract class Model
{
    protected \PDO $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }
}
