-- ============================================================
--  BookManager · Creación de la base de datos local
--  Ejecutar UNA sola vez en MySQL / MariaDB.
--
--  Después importa el archivo `dblibreria.sql` dentro de la
--  base de datos creada.
-- ============================================================

CREATE DATABASE IF NOT EXISTS dblibreria
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Usuario sugerido para desarrollo local (opcional).
-- Si ya utilizas root, puedes omitir estas dos líneas.
-- CREATE USER IF NOT EXISTS 'bookmanager'@'localhost' IDENTIFIED BY 'bookmanager123';
-- GRANT ALL PRIVILEGES ON dblibreria.* TO 'bookmanager'@'localhost';
-- FLUSH PRIVILEGES;

USE dblibreria;
