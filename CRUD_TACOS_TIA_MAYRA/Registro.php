<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro - Tacos Tía Mayra</title>
  <link rel="stylesheet" href="EstilosRegistros.css">
</head>
<body>
  <div class="contenedor-crud">
    <img src="Logotipo.png" alt="Logotipo Tía Mayra" class="logo-registro">
    <h2>Registra tu cuenta  / Tacos Tía Mayra</h2>

    <?php
    if (isset($_SESSION['mensaje'])) {
      echo "<div style='margin-bottom: 16px; background: #fff3cd; border: 1px solid #ffeeba; padding: 12px; border-radius: 6px; color: #856404; font-weight: 500; text-align: center;'>"
          . $_SESSION['mensaje'] .
          "</div>";
      unset($_SESSION['mensaje']);
    }
    ?>

    <form action="ProcesarRegistro.php" method="POST" class="formulario-pedidos">
      <!-- Campo visible para ID de usuario -->
      <label for="IdUsuario">ID de Usuario (especificá cuál querés actualizar o eliminar):</label>
      <input type="number" name="IdUsuario" id="IdUsuario" placeholder="Ej. 1, 2, 3...">

      <label for="Usuario">Nombre de Usuario:</label>
      <input type="text" name="Usuario" id="Usuario" required>

      <label for="Clave">Clave de Seguridad:</label>
      <input type="password" name="Clave" id="Clave" required>

      <div class="botones-formulario">
        <button type="submit" name="Accion" value="Registrar">Crear</button>
        <button type="submit" name="Accion" value="Actualizar">Actualizar</button>
        <button type="submit" name="Accion" value="Eliminar">Eliminar</button>
        <a href="Login.php" class="boton-crear-cuenta misma-medida">Regresar</a>
      </div>
    </form>

    <hr>

    <h3>Usuarios Registrados</h3>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Usuario</th>
          <th>Clave</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include("Conexion.php");
        $consulta = "SELECT * FROM t_usuarios ORDER BY IdUsuario DESC";
        $resultado = mysqli_query($Conexion, $consulta);

        if ($resultado) {
          if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
              echo "<tr>";
              echo "<td>" . $fila['IdUsuario'] . "</td>";
              echo "<td>" . $fila['Usuario'] . "</td>";
              echo "<td>*****</td>"; // Clave oculta
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='3' style='text-align:center; color:#999;'>No hay usuarios registrados.</td></tr>";
          }
        } else {
          echo "<tr><td colspan='3' style='color:red;'>Error en la consulta: " . mysqli_error($Conexion) . "</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
