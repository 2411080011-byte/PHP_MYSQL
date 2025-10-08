<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Vendedores</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .modal { display: none; }
        .modal.active { display: flex; }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center py-12">

<?php
include '../controladores/conexion.php';

$sql = "SELECT * FROM ventas";
$con_sql = mysqli_query($conexion, $sql);
?>

<!-- Encabezado -->
<h1 class="text-4xl font-bold text-gray-800 mb-6">Gestión de Vendedores</h1>

<!-- Botón para abrir modal -->
<button id="openModalBtn" 
    class="mb-8 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow-lg transition-all">
    ➕ Agregar nuevo vendedor
</button>

<!-- Tabla de vendedores -->
<div class="w-full max-w-5xl overflow-x-auto shadow-lg rounded-lg bg-white">
    <table class="w-full text-sm text-left text-gray-700">
        <thead class="bg-gray-800 text-white uppercase text-xs">
            <tr>
                <th class="px-6 py-3">ID</th>
                <th class="px-6 py-3">Vendedor</th>
                <th class="px-6 py-3">Dirección</th>
                <th class="px-6 py-3">Fecha</th>
                <th class="px-6 py-3 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($rows = mysqli_fetch_array($con_sql)) { ?>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-4"><?= $rows['id'] ?></td>
                <td class="px-6 py-4 font-medium"><?= $rows['vendedor'] ?></td>
                <td class="px-6 py-4"><?= $rows['direccion'] ?></td>
                <td class="px-6 py-4"><?= $rows['fecha'] ?></td>
                <td class="px-6 py-4 flex justify-center gap-3">
                    <a href="../controladores/editarVendedor.php?edit_id=<?= $rows['id'] ?>" 
                       class="px-3 py-1 rounded-md bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold transition">
                       Editar
                    </a>
                    <a href="../controladores/detallesVendedor.php?det_id=<?= $rows['id'] ?>" 
                       class="px-3 py-1 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                       Detalles
                    </a>
                    <a href="../controladores/verificarEliminar.php?eli_id=<?= $rows['id'] ?>"
                       class="px-3 py-1 rounded-md bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                       Eliminar
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="modal" class="modal fixed inset-0 bg-black bg-opacity-50 justify-center items-center z-50">
  <div class="bg-white rounded-xl shadow-2xl w-11/12 max-w-md p-6 animate-fadeIn">
    <div class="flex justify-between items-center border-b pb-3">
      <h2 class="text-xl font-semibold text-gray-800">Agregar nuevo vendedor</h2>
      <button id="closeModalBtn" class="text-gray-500 hover:text-gray-800 text-2xl leading-none">&times;</button>
    </div>
    <form action="../controladores/agregarVendedor.php" method="POST" class="mt-4 space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del vendedor</label>
        <input type="text" name="vendedor" required
               class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-400 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
        <input type="text" name="direccion" required
               class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-400 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
        <input type="date" name="fecha" required
               class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-400 outline-none">
      </div>
      <div class="flex justify-end gap-3 pt-3">
        <button type="button" id="cancelModalBtn"
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-md text-gray-800 font-semibold">
                Cancelar
        </button>
        <button type="submit"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-md text-white font-semibold">
                Guardar
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Scripts -->
<script>
const modal = document.getElementById('modal');
document.getElementById('openModalBtn').addEventListener('click', () => modal.classList.add('active'));
document.getElementById('closeModalBtn').addEventListener('click', () => modal.classList.remove('active'));
document.getElementById('cancelModalBtn').addEventListener('click', () => modal.classList.remove('active'));
</script>

</body>
</html>
