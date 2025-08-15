<?php
$Conexion = mysqli_connect("localhost", "root", "", "bd_crud");

if (!$Conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>