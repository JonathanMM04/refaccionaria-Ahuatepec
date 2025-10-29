<?php
include('conexion.php');

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Cifrar el password para compararlo con el de la BD
#$password_cifrada = hash('sha256', $password);

$sql = "SELECT * FROM usuarios WHERE idusuario='$usuario' AND contraseña='$password'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc(); // obtiene los datos del usuario
    session_start();
    $_SESSION['idUsuario'] = $usuario;

    if ($fila['idRol'] == 1) {
        header("Location: ../index_admin.php");
    } else if ($fila['idRol'] == 2) {
        header("Location: ../index_cajero.php");
    }
    exit();
} else {
    echo "<script>alert('Usuario o contraseña incorrectos');window.location='login.php';</script>";
}
