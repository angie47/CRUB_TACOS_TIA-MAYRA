<?php
session_start();
include("Conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Accion'])) {
    $accion  = $_POST['Accion'];
    $usuario = $_POST['Usuario'];
    $clave   = $_POST['Clave'];
    $id      = isset($_POST['IdUsuario']) ? intval($_POST['IdUsuario']) : 0;
    $mensaje = "";

    if ($accion === 'Registrar') {
        $insertar = "INSERT INTO t_usuarios (Usuario, Clave) VALUES ('$usuario', '$clave')";
        if (mysqli_query($Conexion, $insertar)) {
            $_SESSION['mensaje'] = "✅ Usuario registrado correctamente.";
        } else {
            $_SESSION['mensaje'] = "❌ Error al registrar: " . mysqli_error($Conexion);
        }
    }

    if ($accion === 'Actualizar') {
        if ($id > 0) {
            $actualizar = "UPDATE t_usuarios SET Usuario = '$usuario', Clave = '$clave' WHERE IdUsuario = $id";
            if (mysqli_query($Conexion, $actualizar)) {
                $_SESSION['mensaje'] = "✅ Usuario actualizado correctamente.";
            } else {
                $_SESSION['mensaje'] = "❌ Error al actualizar: " . mysqli_error($Conexion);
            }
        } else {
            $_SESSION['mensaje'] = "⚠️ Para actualizar necesitás ingresar un ID válido.";
        }
    }

    if ($accion === 'Eliminar') {
        if ($id > 0) {
            $eliminar = "DELETE FROM t_usuarios WHERE IdUsuario = $id";
            if (mysqli_query($Conexion, $eliminar)) {
                $_SESSION['mensaje'] = "🗑️ Usuario eliminado correctamente.";
            } else {
                $_SESSION['mensaje'] = "❌ Error al eliminar: " . mysqli_error($Conexion);
            }
        } else {
            $_SESSION['mensaje'] = "⚠️ Para eliminar necesitás ingresar un ID válido.";
        }
    }

    header("Location: Registro.php");
    exit;
}
?>
