<?php
session_start();

// Credenciales válidas (usuario => contraseña)
$usuarios = [
    "admin" => "admin123",
    "user" => "user123"
];

// Destinos válidos
$destinos = [
    "tailwind" => "tailwind/tail.php",
    "boostrap" => "boostrap/boostrap.php"
];

$error = "";

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = trim($_POST['clave'] ?? '');
    $destino = trim($_POST['destino'] ?? '');

    if (!isset($usuarios[$usuario]) || $usuarios[$usuario] !== $clave) {
        $error = "Usuario o contraseña incorrecta.";
    } elseif (!isset($destinos[$destino])) {
        $error = "Destino inválido. Solo tailwind o boostrap.";
    } else {
        // Redirigir al destino
        header("Location: " . $destinos[$destino]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Profesional</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = { darkMode: 'class' }
</script>
<style>
    body {
        font-family: 'Inter', sans-serif;
    }
    #darkModeToggle img {
        width: 30px;
        height: 30px;
        object-fit: contain;
    }
</style>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900 transition-colors duration-300 relative">

<!-- Botón de modo oscuro con imagen -->
<button id="darkModeToggle" 
    class="fixed top-4 right-4 bg-gray-200 dark:bg-gray-700 p-1 rounded-full focus:outline-none focus:ring-1 focus:ring-gray-600 transition-colors duration-300 z-50">
    <img style="padding: 3px" src="luna.png" alt="Modo Oscuro">
</button>

<div class="bg-white dark:bg-gray-800 p-10 rounded-3xl shadow-xl w-full max-w-sm border border-gray-200 dark:border-gray-700 transition-colors duration-300">
    <h1 class="text-3xl font-semibold text-center mb-6 text-gray-800 dark:text-gray-100">Acceso al Sistema</h1>

    <?php if (!empty($error)): ?>
        <div class="bg-red-100 dark:bg-red-700 text-red-700 dark:text-red-100 text-center p-3 rounded mb-4 border border-red-300 dark:border-red-500 transition-colors duration-300">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-5">
        <div>
            <label class="block text-gray-700 dark:text-gray-200 text-sm font-medium mb-1">Usuario</label>
            <input type="text" name="usuario" required 
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-1 focus:ring-indigo-400 focus:border-indigo-400 outline-none text-gray-800 dark:text-gray-100 dark:bg-gray-700 transition-colors duration-300">
        </div>

        <div>
            <label class="block text-gray-700 dark:text-gray-200 text-sm font-medium mb-1">Contraseña</label>
            <input type="password" name="clave" required 
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-1 focus:ring-indigo-400 focus:border-indigo-400 outline-none text-gray-800 dark:text-gray-100 dark:bg-gray-700 transition-colors duration-300">
        </div>

        <div>
            <label class="block text-gray-700 dark:text-gray-200 text-sm font-medium mb-1">Destino</label>
            <select name="destino" required
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-1 focus:ring-indigo-400 focus:border-indigo-400 outline-none text-gray-800 dark:text-gray-100 dark:bg-gray-700 transition-colors duration-300">
                <option value="">-- Selecciona destino --</option>
                <option value="tailwind" <?= (isset($destino) && $destino === 'tailwind') ? 'selected' : '' ?>>Tailwind Panel</option>
                <option value="boostrap" <?= (isset($destino) && $destino === 'boostrap') ? 'selected' : '' ?>>Bootstrap Panel</option>
            </select>
        </div>

        <button type="submit"
        class="w-full bg-indigo-600 hover:bg-indigo-700 transition-colors py-2 rounded-lg text-white font-medium shadow-sm focus:outline-none focus:ring-1 focus:ring-indigo-400">
            Ingresar
        </button>
    </form>

    <p class="text-sm text-gray-500 dark:text-gray-400 text-center mt-6">© <?= date('Y') ?> Sistema Demo - Profesional</p>
</div>

<script>
    const toggleBtn = document.getElementById('darkModeToggle');
    const html = document.documentElement;

    // Cargar preferencia
    if(localStorage.getItem('darkMode') === 'true') {
        html.classList.add('dark');
    }

    toggleBtn.addEventListener('click', () => {
        html.classList.toggle('dark');
        localStorage.setItem('darkMode', html.classList.contains('dark'));
    });
</script>

</body>
</html>

<!-- 
$usuarios = ["admin"=>"admin123", "user"=>"user123"];
$destinos = ["tailwind"=>"tailwind/tail.php", "boostrap"=>"boostrap/boostrap.php"];
-->