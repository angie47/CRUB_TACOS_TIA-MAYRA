<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login - Tacos Tía Mayra</title>
  <link rel="stylesheet" href="EstilosLogin.css">
  <style>
    .boton-salir {
      display: block;
      margin-top: 12px;
      text-align: center;
      background-color: #f3b59f;
      color: #612f00;
      font-weight: bold;
      border: 2px solid #333;
      padding: 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 15px;
      transition: background 0.3s ease, transform 0.1s ease;
    }

    .boton-salir:hover {
      background-color: #e29983;
      transform: scale(1.02);
    }
  </style>
</head>
<body>
  <div class="login-container">
    <img src="Logotipo.png" alt="Logotipo Tía Mayra" class="logo">
    <h2>Inicio de sesión / Tacos Tía Mayra</h2>

    <form action="Procesar.php" method="POST">
      <label for="Usuario">Nombre de usuario:</label>
      <input type="text" name="Usuario" id="Usuario" required>

      <label for="Clave">Clave de seguridad:</label>
      <input type="password" name="Clave" id="Clave" required>

      <div class="botones-login">
        <button type="submit" name="Accion" value="Login">Acceder al formulario</button>
      </div>
    </form>

    <a href="#" class="boton-salir" onclick="window.close(); return false;">Salir</a>

    <?php
    if (isset($_GET['Error']) && $_GET['Error'] == 1) {
      echo "<p style='color:red;'>Usuario o clave incorrectos.</p>";
    }
    ?>
  </div>
</body>
</html>
