<!--este codigo se asegura de la ruta a la que se dirigira la informacion junto con todos los codigos anteriores.-->
<?php
// agregado
$servidor = "192.168.12.253";
$usuario = "error404";
$password = "mclaren19";
$basedatos = "error404";

$conexion = new mysqli($servidor, $usuario, $password, $basedatos);

if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
