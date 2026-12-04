<!--este codigo se asegura de la ruta a la que se dirigira la informacion junto con toos los codigos anteriores.-->
<?php
// agregado
$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "registrados";

$conexion = new mysqli($servidor, $usuario, $password, $basedatos);

if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
