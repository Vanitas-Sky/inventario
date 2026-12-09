
<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

//Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$marca = $_POST['marca'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$precio = $_POST['precio'] ?? '';

// Comprobar que los datos tengan el tipo esperado
if (
    !is_string($nombre)
    || !is_string($marca)
    || !is_string($cantidad)
    || !is_string($precio)
) {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Eliminar espacios innecesarios
$nombre = trim($nombre);
$marca = trim($marca);
$cantidad = trim($cantidad);
$precio = trim($precio);

// Verificar campos vacíos
if ($nombre === '' || $marca === '' || $cantidad === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validar el nombre del producto
if (!validarNombreProducto($nombre)) {
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

if (!validarMarcaProducto($marca)) {
    header('Location: index.php?estado=marca_invalida');
    exit;
}

// Validar la cantidad
if (!validarCantidadProducto($cantidad)) {
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

if (!validarPrecioProducto($precio)) {
    header('Location: index.php?estado=precio_invalido');
    exit;
}

// Guardar en la base de datos
$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, marca, cantidad, precio)
     VALUES (:nombre, :marca, :cantidad, :precio)'
);
$sentencia->execute([
    'nombre' => $nombre,
    'marca' => $marca,
    'cantidad' => (int) $cantidad,
    'precio' => (float) $precio // NUEVO
]);

// Regresar al formulario
header('Location: index.php?estado=guardado');
exit;
