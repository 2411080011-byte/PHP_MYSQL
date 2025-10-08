<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vendedor = $_POST['vendedor'];
    $direccion = $_POST['direccion'];
    $fecha = $_POST['fecha'];

    $sql = "INSERT INTO ventas (vendedor, direccion, fecha) VALUES ('$vendedor', '$direccion', '$fecha')";

    echo '<!doctype html><html lang="es"><head>
    <meta charset="utf-8"><script src="https://cdn.tailwindcss.com"></script>
    <title>Resultado</title></head><body class="flex items-center justify-center h-screen bg-gray-100">';

    if (mysqli_query($conexion, $sql)) {
        echo '
        <div class="bg-white p-8 rounded-lg shadow-md text-center">
            <h2 class="text-2xl font-semibold text-green-600 mb-3">✅ Vendedor agregado correctamente</h2>
            <a href="../tailwind/tail.php" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md">Volver</a>
        </div>';
    } else {
        echo '
        <div class="bg-white p-8 rounded-lg shadow-md text-center">
            <h2 class="text-2xl font-semibold text-red-600 mb-3">❌ Error al agregar vendedor</h2>
            <p class="text-gray-700 mb-4">' . mysqli_error($conexion) . '</p>
            <a href="../tailwind/tail.php" class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-md">Volver</a>
        </div>';
    }

    echo '</body></html>';
}
?>
