<?php
include '../controladores/conexion.php';

if (!isset($_GET['id'])) {
  echo "<script>alert('Vendedor no encontrado'); window.location='boostrap.php';</script>";
  exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM ventas WHERE id='$id'";
$resultado = mysqli_query($conexion, $sql);
$vendedor = mysqli_fetch_assoc($resultado);

if (!$vendedor) {
  echo "<script>alert('Vendedor no encontrado'); window.location='boostrap.php';</script>";
  exit;
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Vendedor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
<div class="container">
  <div class="card shadow">
    <div class="card-header bg-warning text-dark">
      <h4>Editar Vendedor</h4>
    </div>
    <div class="card-body">
      <form method="POST" onsubmit="return confirmarEdicion();">
        <input type="hidden" name="id" value="<?= $vendedor['id'] ?>">
        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" name="vendedor" value="<?= htmlspecialchars($vendedor['vendedor']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Dirección</label>
          <input type="text" name="direccion" value="<?= htmlspecialchars($vendedor['direccion']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Fecha</label>
          <input type="date" name="fecha" value="<?= $vendedor['fecha'] ?>" class="form-control" required>
        </div>
        <button type="submit" name="editar" class="btn btn-success">Guardar Cambios</button>
        <a href="boostrap.php" class="btn btn-secondary">Cancelar</a>
      </form>
    </div>
  </div>
</div>

<script>
function confirmarEdicion() {
  return confirm("¿Deseas guardar los cambios realizados?");
}
</script>

</body>
</html>

<?php
if (isset($_POST['editar'])) {
  $id = $_POST['id'];
  $vendedor = mysqli_real_escape_string($conexion, $_POST['vendedor']);
  $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
  $fecha = $_POST['fecha'];

  $update = "UPDATE ventas SET vendedor='$vendedor', direccion='$direccion', fecha='$fecha' WHERE id='$id'";
  mysqli_query($conexion, $update);

  echo "<script>alert('Cambios guardados correctamente'); window.location='boostrap.php';</script>";
}
?>
