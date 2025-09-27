<?php
session_start();
require 'conexion.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_POST['csrf']) || $_POST['csrf'] !== ($_SESSION['csrf'] ?? '')) {
  die('Token CSRF inválido.');
}

// Obtener datos
$nombre   = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$correo   = trim($_POST['correo'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');

// Validación
$errors = [];
if ($nombre === '') $errors[] = 'Nombre es requerido.';
if ($apellido === '') $errors[] = 'Apellido es requerido.';
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errors[] = 'Correo inválido.';
if ($telefono === '' || !preg_match('/^[0-9+\s\-\(\)]{6,25}$/', $telefono)) {
  $errors[] = 'Teléfono inválido (mín 6 caracteres numéricos).';
}

if ($errors) {
  foreach ($errors as $e) {
    echo "<p style='color:red;'>".htmlspecialchars($e)."</p>";
  }
  echo "<p><a href='formulario.php'>Volver</a></p>";
  exit;
}

// Insertar en DB
try {
  $stmt = $pdo->prepare(
    "INSERT INTO contactos (nombre, apellido, correo, telefono) 
     VALUES (:nombre, :apellido, :correo, :telefono)"
  );
  $stmt->execute([
    ':nombre'   => $nombre,
    ':apellido' => $apellido,
    ':correo'   => $correo,
    ':telefono' => $telefono,
  ]);

  echo "<p>Registro guardado correctamente.</p>";
  echo "<p><a href='formulario.php'>Agregar otro</a> | 
            <a href='listar.php'>Ver registros</a></p>";

} catch (PDOException $e) {
  if ($e->getCode() === '23000') {
    echo "<p style='color:red;'>El correo ya está registrado.</p>";
  } else {
    echo "<p style='color:red;'>Error al guardar: " . htmlspecialchars($e->getMessage()) . "</p>";
  }
  echo "<p><a href='formulario.php'>Volver</a></p>";
}
