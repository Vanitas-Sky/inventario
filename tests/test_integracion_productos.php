<?php
$codigoSalida = 0;

try {
    require __DIR__ . '/conexion_pruebas.php';
    echo "Conectado: Se conectó a la base inventario_test.\n";
    
    // I1. INTEGRACIÓN VÁLIDA
    $conexion->beginTransaction();
    echo "\nEjecutando I1: Registro válido...\n";
    
    $consulta = $conexion->prepare(
        'INSERT INTO productos (nombre, marca, cantidad, precio)
         VALUES (:nombre, :marca, :cantidad, :precio)'
    );
    $consulta->execute([
        'nombre' => 'Teclado',
        'marca' => 'Logitech',
        'cantidad' => 10,
        'precio' => 250.50
    ]);
    $id = $conexion->lastInsertId();
    
    $verificacion = $conexion->prepare(
        'SELECT nombre, marca, precio FROM productos WHERE id = :id'
    );
    $verificacion->execute(['id' => $id]);
    $productoGuardado = $verificacion->fetch();
    
    if (
        $productoGuardado
        && $productoGuardado['nombre'] === 'Teclado'
        && $productoGuardado['marca'] === 'Logitech'
        && (float) $productoGuardado['precio'] === 250.50
    ) {
        echo "CORRECTO I1: El producto y su marca se guardaron y recuperaron correctamente.\n";
    } else {
        echo "ERROR I1: El producto no se guardó como se esperaba.\n";
        $codigoSalida = 1;
    }
    // Limpiar (Rollback)
    $conexion->rollBack();
    echo "Limpieza I1 completada.\n";


    // I2. INTEGRACIÓN INVÁLIDA (Precio fuera de rango)
    $conexion->beginTransaction();
    echo "\nEjecutando I2: Registro inválido (Precio mayor a 500)...\n";
    
    $precioInvalido = 600;
    require_once __DIR__ . '/../src/validaciones.php';
    
    // Simulamos el flujo lógico de guardar.php
    if (!validarPrecioProducto($precioInvalido)) {
        echo "CORRECTO I2: La validación rechazó el dato antes del INSERT, no se creó registro.\n";
    } else {
        // Si fallara la validación y llegara aquí, sería un error
        $consulta->execute([
            'nombre' => 'Monitor',
            'marca' => 'Samsung',
            'cantidad' => 5,
            'precio' => $precioInvalido
        ]);
        echo "ERROR I2: El sistema permitió el registro de un precio inválido.\n";
        $codigoSalida = 1;
    }
    // Limpiar por seguridad
    $conexion->rollBack();
    echo "Limpieza I2 completada.\n";

    // I3. INTEGRACIÓN INVÁLIDA (Marca fuera de rango)
    $conexion->beginTransaction();
    echo "\nEjecutando I3: Registro inválido (Marca demasiado corta)...\n";

    $marcaInvalida = 'A';
    $conteoAntes = (int) $conexion->query(
        'SELECT COUNT(*) FROM productos'
    )->fetchColumn();

    if (!validarMarcaProducto($marcaInvalida)) {
        $conteoDespues = (int) $conexion->query(
            'SELECT COUNT(*) FROM productos'
        )->fetchColumn();

        if ($conteoDespues === $conteoAntes) {
            echo "CORRECTO I3: La validación rechazó la marca y no creó un registro.\n";
        } else {
            echo "ERROR I3: Se creó un registro con una marca inválida.\n";
            $codigoSalida = 1;
        }
    } else {
        $consulta->execute([
            'nombre' => 'Monitor',
            'marca' => $marcaInvalida,
            'cantidad' => 5,
            'precio' => 250
        ]);
        echo "ERROR I3: El sistema permitió el registro de una marca inválida.\n";
        $codigoSalida = 1;
    }

    $conexion->rollBack();
    echo "Limpieza I3 completada.\n";

} catch (PDOException $error) {
    echo "ERROR CRÍTICO: " . $error->getMessage() . "\n";
    if ($conexion !== null && $conexion->inTransaction()) {
        $conexion->rollBack();
    }
    $codigoSalida = 1;
}

exit($codigoSalida);
