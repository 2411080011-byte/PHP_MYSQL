<?php
include 'conexion.php';

if (isset($_GET['det_id'])) {
    $id = $_GET['det_id'];
    $query = "SELECT * FROM ventas WHERE id = '$id'";
    $result = mysqli_query($conexion, $query);
    $row = mysqli_fetch_assoc($result);
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Detalles del Vendedor</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
  <h2 class="text-2xl font-bold mb-4 text-gray-800">Detalles del Vendedor</h2>
  <p class="mb-2"><strong>ID:</strong> <?= $row['id'] ?></p>
  <p class="mb-2"><strong>Nombre:</strong> <?= $row['vendedor'] ?></p>
  <p class="mb-2"><strong>Dirección:</strong> <?= $row['direccion'] ?></p>
  <p class="mb-4"><strong>Fecha:</strong> <?= $row['fecha'] ?></p>

  <div class="flex justify-between mt-4">
    <a href="../tailwind/tail.php" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Volver</a>
    <a href="editarVendedor.php?edit_id=<?= $row['id'] ?>" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Editar</a>
  </div>
</div>

</body>
</html>
