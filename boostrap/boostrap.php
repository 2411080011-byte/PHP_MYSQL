<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestión de Vendedores</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      padding: 40px;
    }
    h1 {
      color: #0d6efd;
      font-weight: bold;
      margin-bottom: 30px;
    }
    .table-container {
      background: #fff;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<?php include '../controladores/conexion.php'; ?>

<div class="container text-center">
  <h1>Gestión de Vendedores</h1>

  <!-- Botón para abrir el modal -->
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregar">
    ➕ Agregar Nuevo Vendedor
  </button>

  <div class="table-container">
    <table class="table table-hover table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Vendedor</th>
          <th>Dirección</th>
          <th>Fecha</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      <?php
        $sql = "SELECT * FROM ventas ORDER BY id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
          while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "
              <tr>
                <td>{$fila['id']}</td>
                <td>{$fila['vendedor']}</td>
                <td>{$fila['direccion']}</td>
                <td>{$fila['fecha']}</td>
                <td>
                  <a href='detalleVendedor.php?id={$fila['id']}' class='btn btn-info btn-sm'>Detalle</a>
                  <a href='editarVendedor.php?id={$fila['id']}' class='btn btn-warning btn-sm'>Editar</a>
                  <a href='eliminarVendedor.php?id={$fila['id']}' class='btn btn-danger btn-sm'>Eliminar</a>
                </td>
              </tr>
            ";
          }
        } else {
          echo "<tr><td colspan='5' class='text-muted'>No hay vendedores registrados.</td></tr>";
        }

        // Confirmación y eliminación
        if (isset($_GET['eliminar'])) {
          $id = $_GET['eliminar'];
          echo "
          <script>
            if (confirm('¿Deseas eliminar este vendedor definitivamente?')) {
              window.location.href='boostrap.php?confirmarEliminar=$id';
            } else {
              window.location.href='boostrap.php';
            }
          </script>";
        }

        if (isset($_GET['confirmarEliminar'])) {
          $id = $_GET['confirmarEliminar'];
          mysqli_query($conexion, "DELETE FROM ventas WHERE id='$id'");
          echo "<script>alert('Vendedor eliminado correctamente'); window.location='boostrap.php';</script>";
        }
      ?>
      </tbody>
    </table>
  </div>
</div>

<!-- MODAL: Agregar nuevo vendedor -->
<div class="modal fade" id="modalAgregar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" onsubmit="return confirmarAgregar();">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Agregar Nuevo Vendedor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nombre del vendedor</label>
            <input type="text" name="vendedor" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" name="agregar" class="btn btn-success">Guardar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php
// Insertar nuevo registro
if (isset($_POST['agregar'])) {
  $vendedor = mysqli_real_escape_string($conexion, $_POST['vendedor']);
  $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
  $fecha = $_POST['fecha'];

  echo "
  <script>
    if (confirm('¿Confirmas el registro de este nuevo vendedor?')) {
      window.location.href='boostrap.php?insertar=" . urlencode($vendedor) . "&direccion=" . urlencode($direccion) . "&fecha=" . urlencode($fecha) . "';
    } else {
      window.location.href='boostrap.php';
    }
  </script>";
}

if (isset($_GET['insertar'])) {
  $vendedor = urldecode($_GET['insertar']);
  $direccion = urldecode($_GET['direccion']);
  $fecha = urldecode($_GET['fecha']);

  $insert = "INSERT INTO ventas (vendedor, direccion, fecha) VALUES ('$vendedor', '$direccion', '$fecha')";
  mysqli_query($conexion, $insert);
  echo "<script>alert('Vendedor agregado exitosamente'); window.location='boostrap.php';</script>";
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function confirmarEliminacion() {
    return confirm("¿Estás seguro de eliminar este registro?");
  }
  function confirmarAgregar() {
    return true;
  }
</script>

</body>
</html>
