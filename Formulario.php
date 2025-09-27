<?php
session_start();
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Formulario - Contactos</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;max-width:720px;margin:20px;}
    label{display:block;margin:8px 0;}
    input{padding:6px;width:100%;box-sizing:border-box;}
    button{margin-top:12px;padding:8px 16px;}
  </style>
</head>
<body>
  <h1>Registrar contacto</h1>
  <form action="insertar.php" method="post" novalidate>
    <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">

    <label>Nombre:
      <input type="text" name="nombre" required maxlength="100">
    </label>

    <label>Apellido:
      <input type="text" name="apellido" required maxlength="100">
    </label>

    <label>Correo:
      <input type="email" name="correo" required maxlength="150">
    </label>

    <label>Teléfono:
      <input type="tel" name="telefono" required maxlength="25" 
             pattern="[0-9+\s()-]{6,25}">
    </label>

    <button type="submit">Guardar</button>
  </form>

  <p><a href="listar.php">Ver registros</a></p>
</body>
</html>
