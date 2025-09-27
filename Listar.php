<?php
require 'conexion.php';
$stmt = $pdo->query(
  "SELECT id, nombre, apellido, correo, telefono, creado_at 
   FROM contactos ORDER BY creado_at DESC"
);
$contactos = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Contactos registrados</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>
  <h1>Contactos</h1>
  <p><a href="formulario.php">Volver al formulario</a></p>

  <?php if (count($contactos) === 0): ?>
    <p>No hay registros aún.</p>
  <?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0">
      <thead>
        <tr>
          <th>ID</th><th>Nombre</th><th>Apellido</th>
          <th>Correo</th><th>Teléfono</th><th>Creado</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($contactos as $c): ?>
        <tr>
          <td><?php echo $c['id']; ?></td>
          <td><?php echo htmlspecialchars($c['nombre']); ?></td>
          <td><?php echo htmlspecialchars($c['apellido']); ?></td>
          <td><?php echo htmlspecialchars($c['correo']); ?></td>
          <td><?php echo htmlspecialchars($c['telefono']); ?></td>
          <td><?php echo $c['creado_at']; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
