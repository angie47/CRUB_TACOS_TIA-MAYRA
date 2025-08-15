<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pedidos - Tacos Tía Mayra</title>
  <link rel="stylesheet" href="EstilosIndex.css">
</head>
<body>
  <img src="Logotipo.png" alt="Logotipo Tía Mayra" class="logo-esquina">

  <div class="contenedor-crud">
    <h2>Gestión de Pedidos / Tacos Tía Mayra</h2>

    <div style="text-align: right; margin-bottom: 10px;">
      <a href="Registro.php" class="boton-registrarse">Registrarse</a>
    </div>

    <form action="Procesar.php" method="POST" class="formulario-pedidos">
      <label for="IdPedido">ID del Pedido (para actualizar o eliminar):</label>
      <input type="number" name="IdPedido" id="IdPedido" placeholder="Ej. 1, 2, 3...">

      <label for="NombreCliente">Nombre del Cliente:</label>
      <input type="text" name="NombreCliente" id="NombreCliente">

      <label for="Telefono">Teléfono de Contacto:</label>
      <input type="tel" name="Telefono" id="Telefono">

      <label for="Direccion">Dirección de Entrega:</label>
      <input type="text" name="Direccion" id="Direccion">

      <label for="Producto">Tipo de Taco:</label>
      <select name="Producto" id="Producto">
        <option value="">-- Selecciona --</option>
        <option value="Taco de Pollo">Taco de Pollo</option>
        <option value="Taco de Res">Taco de Res</option>
        <option value="Taco Vegetariano">Taco Vegetariano</option>
        <option value="Taco Mixto">Taco Mixto</option>
        <option value="Taco de Birria">Taco de Birria</option>
        <option value="Taco Mexicano">Taco Mexicano</option>
      </select>

      <label for="Cantidad">Cantidad:</label>
      <input type="number" name="Cantidad" id="Cantidad">

      <label for="MetodoPago">Método de Pago:</label>
      <select name="MetodoPago" id="MetodoPago">
        <option value="">-- Selecciona --</option>
        <option value="Efectivo">Efectivo</option>
        <option value="Tarjeta">Tarjeta</option>
        <option value="Transferencia">Transferencia</option>
      </select>

      <label for="FechaPedido">Fecha del Pedido:</label>
      <input type="date" name="FechaPedido" id="FechaPedido">

      <label for="HoraEntrega">Hora de Entrega:</label>
      <input type="time" name="HoraEntrega" id="HoraEntrega">

      <label for="EstadoPedido">Estado del Pedido:</label>
      <select name="EstadoPedido" id="EstadoPedido">
        <option value="">-- Selecciona --</option>
        <option value="En proceso">En proceso</option>
        <option value="Listo">Listo</option>
        <option value="Entregado">Entregado</option>
        <option value="Cancelado">Cancelado</option>
      </select>

      <label for="Empleado">Empleado que Atendió:</label>
      <input type="text" name="Empleado" id="Empleado">

      <label for="Comentarios">Comentarios:</label>
      <textarea name="Comentarios" id="Comentarios" rows="3" placeholder="Observaciones del cliente..."></textarea>

      <div class="botones-formulario">
        <button type="submit" name="Accion" value="Crear">Crear</button>
        <button type="submit" name="Accion" value="Actualizar">Actualizar</button>
        <button type="submit" name="Accion" value="Eliminar">Eliminar</button>
      </div>
    </form>

    <form action="Procesar.php" method="POST" style="margin-top: 20px; text-align: center;">
      <input type="text" name="NombreCliente" placeholder="Buscar cliente..." class="campo-busqueda">
      <button type="submit" name="Accion" value="Buscar" class="boton-buscar">Buscar</button>
    </form>

    <hr>

    <h3>Pedidos Registrados</h3>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Cliente</th>
          <th>Teléfono</th>
          <th>Dirección</th>
          <th>Producto</th>
          <th>Cantidad</th>
          <th>Método de Pago</th>
          <th>Fecha</th>
          <th>Hora</th>
          <th>Estado</th>
          <th>Empleado</th>
          <th>Comentarios</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include("Conexion.php");
        mysqli_select_db($Conexion, "bd_crud"); // ← conexión a la base correcta

        $filtro = "";
        if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
          $busqueda = mysqli_real_escape_string($Conexion, $_GET['buscar']);
          $filtro = "WHERE nombre_cliente LIKE '%$busqueda%'";
        }

        $consulta = "SELECT * FROM t_pedidos $filtro ORDER BY id_pedido DESC";
        $resultado = mysqli_query($Conexion, $consulta);

        if (!$resultado) {
          echo "<tr><td colspan='12' style='color: red; text-align: center;'>❌ Error en la consulta: " . mysqli_error($Conexion) . "</td></tr>";
        } elseif (mysqli_num_rows($resultado) > 0) {
          while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>";
            echo "<td>" . $fila['id_pedido'] . "</td>";
            echo "<td>" . $fila['nombre_cliente'] . "</td>";
            echo "<td>" . $fila['telefono'] . "</td>";
            echo "<td>" . $fila['direccion_entrega'] . "</td>";
            echo "<td>" . $fila['producto'] . "</td>";
            echo "<td>" . $fila['cantidad'] . "</td>";
            echo "<td>" . $fila['metodo_pago'] . "</td>";
            echo "<td>" . $fila['fecha_pedido'] . "</td>";
            echo "<td>" . $fila['hora_entrega'] . "</td>";
            echo "<td>" . $fila['estado'] . "</td>";
            echo "<td>" . $fila['empleado'] . "</td>";
            echo "<td>" . $fila['comentarios'] . "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='12' style='text-align: center; color: #999;'>No hay pedidos registrados.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Script para activar required solo al crear -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const form = document.querySelector(".formulario-pedidos");
      const inputs = form.querySelectorAll("input, select, textarea");

      form.addEventListener("submit", function (e) {
        const accion = e.submitter.value;

        if (accion === "Crear") {
          inputs.forEach(input => {
            if (input.name !== "IdPedido") {
              input.setAttribute("required", "required");
            }
          });
        } else {
          inputs.forEach(input => {
            input.removeAttribute("required");
          });
        }
      });
    });
  </script>
</body>
</html>
