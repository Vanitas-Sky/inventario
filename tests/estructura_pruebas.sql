CREATE TABLE IF NOT EXISTS productos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(60) NOT NULL,
    marca VARCHAR(60) NOT NULL DEFAULT 'Sin marca',
    cantidad INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    fecharegistro TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

SET @marca_existe = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'productos'
      AND COLUMN_NAME = 'marca'
);

SET @agregar_marca = IF(
    @marca_existe = 0,
    "ALTER TABLE productos ADD COLUMN marca VARCHAR(60) NOT NULL DEFAULT 'Sin marca' AFTER nombre",
    "SELECT 1"
);

PREPARE sentencia_marca FROM @agregar_marca;
EXECUTE sentencia_marca;
DEALLOCATE PREPARE sentencia_marca;