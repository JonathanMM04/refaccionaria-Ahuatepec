<?php
$host = "localhost";
$usuario = "admin"; 
$contraseña = "Ahua123@tepec"; 
$baseDatos = "refaccionaria";

$conexion = new mysqli($host, $usuario, $contraseña, $baseDatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
} else {
    echo "Conexión exitosa a la base de datos";
}
?>
