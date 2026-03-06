<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/EmpleadoController.php';

$empleado       = EmpleadoController::obtenerEmpleado($_GET['id']);
$especialidades = EmpleadoController::obtenerEspecialidades();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    EmpleadoController::editarEmpleado($_POST);
    header("Location: Listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Editar empleado</title>
</head>
<body>

<nav class="navbar">
    <a href="../administrador/Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="Listar.php">Empleados</a></li>
        <li><a href="../../logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page page-md">
    <div class="page-header">
        <h2>Editar empleado</h2>
        <p>Actualizá los datos del empleado registrado en el sistema.</p>
    </div>

    <div class="card">
        <form method="POST">
            <input type="hidden" name="id_empleado" value="<?= htmlspecialchars($empleado['id_empleado']) ?>">

            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre"
                       value="<?= htmlspecialchars($empleado['nombre']) ?>" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido</label>
                <input type="text" id="apellido" name="apellido"
                       value="<?= htmlspecialchars($empleado['apellido']) ?>" required>
            </div>

            <div class="form-group">
                <label for="id_especialidad">Especialidad <br> Aviso : Al cambiar la especialidad del profesional, 
                        los turnos históricos y pendientes  mostrarán la nueva especialidad asignada </label>
                <select name="id_especialidad" id="id_especialidad" required>
                    <option value="">Seleccione una especialidad</option>
                    <?php foreach ($especialidades as $esp): ?>
                        <option value="<?= $esp['id_especialidad'] ?>"
                            <?= $esp['id_especialidad'] == $empleado['id_especialidad'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($esp['nombre']) ?>
                        </option>
                        
                    <?php endforeach; ?>
                        
                </select>
            </div>

            <button type="submit">Guardar cambios</button>
        </form>
    </div>

    <a href="Listar.php" class="back-link">← Volver al listado</a>
</div>

</body>
</html>