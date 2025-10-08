<?php
include '../controladores/conexion.php';

if (!isset($_GET['id'])) {
  echo "<script>alert('Vendedor no encontrado'); window.location='boostrap.php';</script>";
  exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM ventas WHERE id = '$id'";
$resultado = mysqli_query($conexion, $sql);
$vendedor = mysqli_fetch_assoc($resultado);

if (!$vendedor) {
  echo "<script>alert('No existe este vendedor'); window.location='boostrap.php';</script>";
  exit;
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Detalle del Vendedor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
<div class="container">
  <div class="card shadow">
    <div class="card-header bg-info text-white">
      <h4>Detalle del Vendedor</h4>
    </div>
    <div class="card-body">
      <p><strong>ID:</strong> <?= $vendedor['id'] ?></p>
      <p><strong>Nombre:</strong> <?= htmlspecialchars($vendedor['vendedor']) ?></p>
      <p><strong>Dirección:</strong> <?= htmlspecialchars($vendedor['direccion']) ?></p>
      <p><strong>Fecha:</strong> <?= $vendedor['fecha'] ?></p>
      <a href="boostrap.php" class="btn btn-secondary mt-3">Regresar</a>
    </div>
  </div>
</div>
</body>
</html>
