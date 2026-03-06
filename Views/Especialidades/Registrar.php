
<?php
session_start();
require_once __DIR__ . '/../../Controller/EspecialidadController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    EspecialidadController::registrarEspecialidad();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Registrar Especialidad</title>
</head>
<body>

<nav class="navbar">
    <a href="../administrador/Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="Listar.php">Especialidades</a></li>
        <li><a href="../../logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page page-sm">
    <div class="page-header">
        <h2>Nueva especialidad</h2>
        <p>Agregá una nueva especialidad al sistema.</p>
    </div>

    <div class="card">
        <form method="POST">
            <div class="form-group">
                <label for="nombre">Nombre de la especialidad</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej: Traumatología" required>
            </div>
            <button type="submit">Registrar especialidad</button>
        </form>
    </div>

    <a href="Listar.php" class="back-link">← Volver al listado</a>
</div>

</body>
</html>