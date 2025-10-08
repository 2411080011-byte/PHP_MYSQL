<?php
include 'conexion.php';

// Obtener datos del vendedor a editar
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $query = "SELECT * FROM ventas WHERE id = '$id'";
    $result = mysqli_query($conexion, $query);
    $row = mysqli_fetch_assoc($result);
}

// Actualizar datos si el usuario confirma
if (isset($_POST['confirm_update'])) {  // cambiamos el nombre del botón para identificarlo
    $id = $_POST['id'];
    $vendedor = $_POST['vendedor'];
    $direccion = $_POST['direccion'];
    $fecha = $_POST['fecha'];

    $updateQuery = "UPDATE ventas SET vendedor='$vendedor', direccion='$direccion', fecha='$fecha' WHERE id='$id'";
    mysqli_query($conexion, $updateQuery);

    // Redirigir al archivo principal
    header("Location: ../tailwind/tail.php");
    exit;
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Vendedor</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .modal { display: none; }
    .modal.active { display: flex; }
  </style>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<!-- Contenedor principal -->
<div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
  <h2 class="text-2xl font-bold mb-4 text-gray-800">Editar vendedor</h2>

  <form id="editForm" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <div class="mb-4">
      <label class="block mb-1 text-gray-700 font-medium">Nombre</label>
      <input type="text" name="vendedor" value="<?= $row['vendedor'] ?>" required class="w-full border rounded px-3 py-2">
    </div>

    <div class="mb-4">
      <label class="block mb-1 text-gray-700 font-medium">Dirección</label>
      <input type="text" name="direccion" value="<?= $row['direccion'] ?>" required class="w-full border rounded px-3 py-2">
    </div>

    <div class="mb-4">
      <label class="block mb-1 text-gray-700 font-medium">Fecha</label>
      <input type="date" name="fecha" value="<?= $row['fecha'] ?>" required class="w-full border rounded px-3 py-2">
    </div>

    <div class="flex justify-between">
      <a href="../tailwind/tail.php" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Cancelar</a>
      <button type="button" id="confirmEditBtn" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Actualizar</button>
    </div>
  </form>
</div>

<!-- Modal de confirmación -->
<div id="confirmModal" class="modal fixed inset-0 bg-black bg-opacity-40 justify-center items-center z-50">
  <div class="bg-white rounded-lg shadow-lg w-11/12 max-w-sm p-6 text-center">
    <h3 class="text-xl font-semibold text-gray-800 mb-3">¿Confirmar edición?</h3>
    <p class="text-gray-600 mb-6">¿Estás seguro de que deseas guardar los cambios en este vendedor?</p>
    <div class="flex justify-center gap-4">
      <button id="cancelModalBtn" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Cancelar</button>
      <!-- El botón de confirmar ahora envía el formulario -->
      <button id="confirmModalBtn" name="confirm_update" form="editForm"
              class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Sí, guardar
      </button>
    </div>
  </div>
</div>

<!-- Script para manejar la confirmación -->
<script>
  const confirmModal = document.getElementById('confirmModal');
  const confirmEditBtn = document.getElementById('confirmEditBtn');
  const cancelModalBtn = document.getElementById('cancelModalBtn');

  // Mostrar modal al hacer clic en "Actualizar"
  confirmEditBtn.addEventListener('click', () => {
    confirmModal.classList.add('active');
  });

  // Cancelar confirmación
  cancelModalBtn.addEventListener('click', () => {
    confirmModal.classList.remove('active');
  });
</script>

</body>
</html>
