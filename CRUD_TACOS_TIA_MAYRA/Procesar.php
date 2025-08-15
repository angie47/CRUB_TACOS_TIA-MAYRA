<?php
session_start();
include("Conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Accion'])) {
    $accion = $_POST['Accion'];
    $sql = "";

    // 🔐 LOGIN sin hash — corregido
    if ($accion === "Login") {
        $usuario = mysqli_real_escape_string($Conexion, $_POST['Usuario']);
        $clave   = mysqli_real_escape_string($Conexion, $_POST['Clave']);

        $consulta = "SELECT * FROM t_usuarios WHERE Usuario = '$usuario' AND Clave = '$clave'";
        $resultado = mysqli_query($Conexion, $consulta);

        if (!$resultado) {
            die("❌ Error en la consulta SQL: " . mysqli_error($Conexion));
        }

        if (mysqli_num_rows($resultado) > 0) {
            $_SESSION['usuario'] = $usuario;
            header("Location: Index.php");
            exit;
        } else {
            header("Location: Login.php?Error=1");
            exit;
        }
    }

    // 🧾 USUARIO - REGISTRAR
    if ($accion === "Registrar") {
        $usuario = mysqli_real_escape_string($Conexion, $_POST['Usuario']);
        $clave   = mysqli_real_escape_string($Conexion, $_POST['Clave']);

        $verificar = "SELECT * FROM t_usuarios WHERE Usuario = '$usuario'";
        $existe = mysqli_query($Conexion, $verificar);

        if ($existe && mysqli_num_rows($existe) > 0) {
            $_SESSION['mensaje'] = "⚠️ El usuario ya existe.";
        } else {
            $sql = "INSERT INTO t_usuarios (Usuario, Clave) VALUES ('$usuario', '$clave')";
        }

        if (!empty($sql)) {
            if (mysqli_query($Conexion, $sql)) {
                $_SESSION['mensaje'] = "✅ Usuario registrado correctamente.";
            } else {
                $_SESSION['mensaje'] = "❌ Error al registrar: " . mysqli_error($Conexion);
            }
        }

        header("Location: Registro.php");
        exit;
    }

    // ✏️ USUARIO - ACTUALIZAR
    if ($accion === "Actualizar" && isset($_POST['IdUsuario'])) {
        $id      = intval($_POST['IdUsuario']);
        $usuario = mysqli_real_escape_string($Conexion, $_POST['Usuario']);
        $clave   = mysqli_real_escape_string($Conexion, $_POST['Clave']);

        if ($id > 0) {
            $sql = "UPDATE t_usuarios SET Usuario = '$usuario', Clave = '$clave' WHERE IdUsuario = $id";
        }

        if (!empty($sql)) {
            if (mysqli_query($Conexion, $sql)) {
                $_SESSION['mensaje'] = "✅ Usuario actualizado correctamente.";
            } else {
                $_SESSION['mensaje'] = "❌ Error al actualizar: " . mysqli_error($Conexion);
            }
        } else {
            $_SESSION['mensaje'] = "⚠️ Para actualizar necesitás ingresar un ID válido.";
        }

        header("Location: Registro.php");
        exit;
    }

    // 🗑️ USUARIO - ELIMINAR
    if ($accion === "Eliminar" && isset($_POST['IdUsuario'])) {
        $id = intval($_POST['IdUsuario']);

        if ($id > 0) {
            $sql = "DELETE FROM t_usuarios WHERE IdUsuario = $id";
        }

        if (!empty($sql)) {
            if (mysqli_query($Conexion, $sql)) {
                $_SESSION['mensaje'] = "🗑️ Usuario eliminado correctamente.";
            } else {
                $_SESSION['mensaje'] = "❌ Error al eliminar: " . mysqli_error($Conexion);
            }
        } else {
            $_SESSION['mensaje'] = "⚠️ Para eliminar necesitás ingresar un ID válido.";
        }

        header("Location: Registro.php");
        exit;
    }

    // 📦 CRUD DE PEDIDOS
    $idPedido   = isset($_POST['IdPedido']) ? intval($_POST['IdPedido']) : 0;
    $nombre     = isset($_POST['NombreCliente']) ? mysqli_real_escape_string($Conexion, $_POST['NombreCliente']) : null;
    $telefono   = isset($_POST['Telefono'])       ? mysqli_real_escape_string($Conexion, $_POST['Telefono'])       : null;
    $direccion  = isset($_POST['Direccion'])      ? mysqli_real_escape_string($Conexion, $_POST['Direccion'])      : null;
    $producto   = isset($_POST['Producto'])       ? mysqli_real_escape_string($Conexion, $_POST['Producto'])       : null;
    $cantidad   = isset($_POST['Cantidad'])       ? intval($_POST['Cantidad'])                                     : null;
    $metodo     = isset($_POST['MetodoPago'])     ? mysqli_real_escape_string($Conexion, $_POST['MetodoPago'])     : null;
    $fecha      = isset($_POST['FechaPedido'])    ? mysqli_real_escape_string($Conexion, $_POST['FechaPedido'])    : null;
    $hora       = isset($_POST['HoraEntrega'])    ? mysqli_real_escape_string($Conexion, $_POST['HoraEntrega'])    : null;
    $estado     = isset($_POST['EstadoPedido'])   ? mysqli_real_escape_string($Conexion, $_POST['EstadoPedido'])   : null;
    $empleado   = isset($_POST['Empleado'])       ? mysqli_real_escape_string($Conexion, $_POST['Empleado'])       : null;
    $comentario = isset($_POST['Comentarios'])    ? mysqli_real_escape_string($Conexion, $_POST['Comentarios'])    : null;

    if ($accion === "Buscar" && $nombre !== null) {
        $nombre = urlencode($nombre);
        header("Location: Index.php?buscar={$nombre}");
        exit;
    }

    if ($accion === "Crear") {
        $sql = "INSERT INTO t_pedidos
                (nombre_cliente, telefono, direccion_entrega, producto, cantidad, metodo_pago, fecha_pedido, hora_entrega, estado, empleado, comentarios)
                VALUES
                ('$nombre', '$telefono', '$direccion', '$producto', $cantidad, '$metodo', '$fecha', '$hora', '$estado', '$empleado', '$comentario')";
    }

    if ($accion === "Actualizar" && $idPedido > 0) {
        $campos = [];
        if ($nombre     !== null) $campos[] = "nombre_cliente    = '$nombre'";
        if ($telefono   !== null) $campos[] = "telefono           = '$telefono'";
        if ($direccion  !== null) $campos[] = "direccion_entrega  = '$direccion'";
        if ($producto   !== null) $campos[] = "producto           = '$producto'";
        if ($cantidad   !== null) $campos[] = "cantidad           = $cantidad";
        if ($metodo     !== null) $campos[] = "metodo_pago        = '$metodo'";
        if ($fecha      !== null) $campos[] = "fecha_pedido       = '$fecha'";
        if ($hora       !== null) $campos[] = "hora_entrega       = '$hora'";
        if ($estado     !== null) $campos[] = "estado             = '$estado'";
        if ($empleado   !== null) $campos[] = "empleado           = '$empleado'";
        if ($comentario !== null) $campos[] = "comentarios        = '$comentario'";

        if (!empty($campos)) {
            $sql = "UPDATE t_pedidos SET " . implode(", ", $campos) . " WHERE id_pedido = $idPedido";
        } else {
            echo "⚠️ No se proporcionaron campos para actualizar.";
            exit;
        }
    }

    if ($accion === "Eliminar" && $idPedido > 0) {
        $sql = "DELETE FROM t_pedidos WHERE id_pedido = $idPedido";
    }

    if (!empty($sql)) {
        if (mysqli_query($Conexion, $sql)) {
            header("Location: Index.php");
            exit;
        } else {
            echo "❌ Error en la operación: " . mysqli_error($Conexion);
        }
    }
}
?>
