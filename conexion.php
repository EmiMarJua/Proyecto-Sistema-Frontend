
<?php

$servidor  = "sql208.infinityfree.com"; 
$usuario   = "if0_43545982"; 
$password  = "YyHPGNoG47PPI"; // La contraseña de infity
$baseDatos = "if0_43545982_inventario";

// Crear conexión
$conexion = mysqli_connect(
    $servidor,
    $usuario,
    $password,
    $baseDatos
);

// Comprobar conexión
if (!$conexion) {
    die("Error al conectar con MySQL: " . mysqli_connect_error());
}

// Configurar caracteres
mysqli_set_charset($conexion, "utf8mb4");

?>
