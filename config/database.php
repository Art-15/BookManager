<?php

declare(strict_types=1);

/**
 * ============================================================
 *  Database · Conexión PDO (patrón Singleton)
 * ============================================================
 *  Una única instancia de PDO es reutilizada por todos los
 *  modelos de la aplicación.
 *
 *  PARA PUBLICAR EN INFINITYFREE cambia únicamente las
 *  constantes HOST, DBNAME, USER y PASS por los datos que
 *  entrega el panel (Vista Panel → MySQL Databases).
 *
 *  Ejemplo:
 *      HOST   = 'sql123.infinityfree.com'
 *      DBNAME = 'epiz_12345678_dblibreria'
 *      USER   = 'epiz_12345678'
 *      PASS   = 'tu_contraseña_remota'
 * ============================================================
 */
final class Database
{
    private const HOST    = '127.0.0.1';
    private const PORT    = 3307;
    private const DBNAME  = 'dblibreria';
    private const USER    = 'root';
    private const PASS    = '';
    private const CHARSET = 'utf8mb4';

    private static ?PDO $connection = null;

    /**
     * El constructor es privado: nadie puede hacer `new Database()`.
     * La conexión se obtiene con Database::getConnection().
     */
    private function __construct()
    {
    }

    /**
     * Devuelve siempre la misma conexión PDO.
     *
     * @throws RuntimeException cuando no es posible conectar.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            self::HOST,
            self::PORT,
            self::DBNAME,
            self::CHARSET
        );

        $options = [
            // Los errores se lanzan como excepciones (no silenciosos).
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Los SELECT devuelven arreglos asociativos.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Sentencias preparadas REALES en el servidor MySQL.
            PDO::ATTR_EMULATE_PREPARES   => false,
            // Respeta los tipos numéricos devueltos por MySQL.
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ];

        try {
            self::$connection = new PDO($dsn, self::USER, self::PASS, $options);
        } catch (PDOException $e) {
            error_log('[BookManager] Error de conexión PDO: ' . $e->getMessage());

            throw new RuntimeException(
                'No fue posible conectar con la base de datos. Verifica que MySQL esté activo y que las credenciales de config/database.php sean correctas.',
                0,
                $e
            );
        }

        return self::$connection;
    }

    /**
     * Evita que la conexión se pueda clonar o serializar.
     */
    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new RuntimeException('La conexión a la base de datos no se puede deserializar.');
    }
}
