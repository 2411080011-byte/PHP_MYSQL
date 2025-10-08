<?php
include 'conexion.php';

// Verificamos si llega el ID (para mostrar confirmación)
if (isset($_GET['eli_id'])) {
    $id = intval($_GET['eli_id']); // Convertir a número entero por seguridad

    // Obtener datos del vendedor antes de eliminar
    $query = "SELECT * FROM ventas WHERE id = $id";
    $result = mysqli_query($conexion, $query);
    $vendedor = mysqli_fetch_assoc($result);

    // Si no se encuentra el vendedor
    if (!$vendedor) {
        echo '
        <!doctype html>
        <html lang="es">
        <head>
            <meta charset="utf-8">
            <script src="https://cdn.tailwindcss.com"></script>
            <title>Error</title>
        </head>
        <body class="bg-gray-100 flex justify-center items-center min-h-screen">
            <div class="bg-white p-6 rounded-lg shadow text-center w-full max-w-md">
                <h2 class="text-red-600 font-semibold text-lg mb-3">⚠️ No se encontró el vendedor con ese ID</h2>
                <a href="../tailwind/tail.php" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Volver</a>
            </div>
        </body>
        </html>';
        exit;
    }
}

// Si el usuario confirmó la eliminación
if (isset($_POST['confirm_delete'])) {
    $id = intval($_POST['id']);
    $deleteQuery = "DELETE FROM ventas WHERE id = $id";

    echo '<!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <script src="https://cdn.tailwindcss.com"></script>
        <title>Eliminando...</title>
        <meta http-equiv="refresh" content="4;url=../tailwind/tail.php">
    </head>
    <body class="flex items-center justify-center h-screen bg-gray-100">';

    if (mysqli_query($conexion, $deleteQuery)) {
        echo '
        <div class="bg-white p-8 rounded-xl shadow-lg text-center animate-fadeIn">
            <h2 class="text-2xl font-bold text-red-600 mb-3">🗑️ Vendedor eliminado correctamente</h2>
            <p class="text-gray-600 mb-4">La página se actualizará automáticamente...</p>
            <div class="loader mx-auto mb-3 border-4 border-gray-300 border-t-red-600 rounded-full w-10 h-10 animate-spin"></div>
            <a href="../tailwind/tail.php" class="text-sm text-blue-700 hover:underline">Si no se recarga, haz clic aquí</a>
        </div>';
    } else {
        echo '
        <div class="bg-white p-8 rounded-xl shadow-lg text-center animate-fadeIn">
            <h2 class="text-2xl font-semibold text-red-600 mb-3">❌ Error al eliminar vendedor</h2>
            <p class="text-gray-700 mb-4">' . mysqli_error($conexion) . '</p>
            <a href="../tailwind/tail.php" class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-2 rounded-md">Volver</a>
        </div>';
    }

    echo '
    <style>
        @keyframes spin { to { transform: rotate(360deg); } }
        .animate-spin { animation: spin 1s linear infinite; }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95);} to { opacity: 1; transform: scale(1);} }
        .animate-fadeIn { animation: fadeIn 0.3s ease-out; }
    </style>
    </body>
    </html>';
    exit;
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Confirmar Eliminación</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<!-- Modal de confirmación -->
<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md text-center animate-fadeIn">
  <h2 class="text-2xl font-bold text-red-600 mb-4">⚠️ Confirmar eliminación</h2>
  <p class="text-gray-700 mb-3">¿Estás seguro de que deseas eliminar al siguiente vendedor?</p>

  <div class="bg-gray-50 rounded-lg p-4 text-left mb-6 border">
    <p><span class="font-semibold">🧍 Nombre:</span> <?= htmlspecialchars($vendedor['vendedor']) ?></p>
    <p><span class="font-semibold">🏠 Dirección:</span> <?= htmlspecialchars($vendedor['direccion']) ?></p>
    <p><span class="font-semibold">📅 Fecha:</span> <?= htmlspecialchars($vendedor['fecha']) ?></p>
  </div>

  <form method="POST">
    <input type="hidden" name="id" value="<?= $vendedor['id'] ?>">
    <div class="flex justify-center gap-4">
      <!-- Botón cancelar -->
      <button type="button" onclick="window.location.href='../tailwind/tail.php'" 
        class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-md">
        Cancelar
      </button>

      <!-- Botón confirmar -->
      <button type="submit" name="confirm_delete" 
        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">
        Sí, eliminar
      </button>
    </div>
  </form>
</div>

<style>
  @keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
  }
  .animate-fadeIn {
    animation: fadeIn 0.3s ease-out;
  }
</style>

</body>
</html>
