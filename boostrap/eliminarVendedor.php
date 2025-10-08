<?php
include 'conexion.php';

// Verificar si se envió un ID por GET
if (!isset($_GET['id'])) {
    echo "<script>alert('ID no recibido.'); window.location='boostrap.php';</script>";
    exit;
}

$id = $_GET['id'];

// Buscar el registro antes de eliminar
$sql = "SELECT * FROM ventas WHERE id='$id'";
$resultado = mysqli_query($conexion, $sql);
$vendedor = mysqli_fetch_assoc($resultado);

// Si no existe el vendedor
if (!$vendedor) {
    echo "<script>alert('Vendedor no encontrado.'); window.location='boostrap.php';</script>";
    exit;
}

// Si el usuario confirma la eliminación (envío por POST)
if (isset($_POST['confirmar_eliminar'])) {
    $id = $_POST['id'];

    $delete = "DELETE FROM ventas WHERE id='$id'";
    if (mysqli_query($conexion, $delete)) {
        echo "<script>alert('✅ Vendedor eliminado correctamente.'); window.location='boostrap.php';</script>";
    } else {
        echo "<script>alert('❌ Error al eliminar el vendedor.'); window.location='boostrap.php';</script>";
    }
    exit;
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Eliminar Vendedor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      max-width: 500px;
      margin: 100px auto;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="card">
  <div class="card-header bg-danger text-white text-center">
    <h4>⚠️ Confirmar Eliminación</h4>
  </div>
  <div class="card-body text-center">
    <p class="fw-semibold text-dark mb-4">¿Estás seguro de que deseas eliminar al siguiente vendedor?</p>
    <ul class="list-group mb-4 text-start">
      <li class="list-group-item"><strong>ID:</strong> <?= $vendedor['id'] ?></li>
      <li class="list-group-item"><strong>Nombre:</strong> <?= htmlspecialchars($vendedor['vendedor']) ?></li>
      <li class="list-group-item"><strong>Dirección:</strong> <?= htmlspecialchars($vendedor['direccion']) ?></li>
      <li class="list-group-item"><strong>Fecha:</strong> <?= htmlspecialchars($vendedor['fecha']) ?></li>
    </ul>

    <form method="POST" onsubmit="return confirmarEliminacion();">
      <input type="hidden" name="id" value="<?= $vendedor['id'] ?>">
      <div class="d-flex justify-content-center gap-3">
        <a href="boostrap.php" class="btn btn-secondary">Cancelar</a>
        <button type="submit" name="confirmar_eliminar" class="btn btn-danger">Sí, eliminar</button>
      </div>
    </form>
  </div>
</div>

<script>
function confirmarEliminacion() {
  return confirm("¿Seguro que deseas eliminar este registro?");
}
</script>

</body>
</html>
