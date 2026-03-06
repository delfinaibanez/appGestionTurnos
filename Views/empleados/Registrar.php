
<?php
require_once __DIR__ . '/../../Controller/EmpleadoController.php';

$mensaje        = "";
$error          = false;
$especialidades = EmpleadoController::obtenerEspecialidades();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (EmpleadoController::registrarEmpleado()) {
        $mensaje = "Empleado registrado correctamente.";
    } else {
        $mensaje = "Error al registrar empleado.";
        $error   = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Registrar Empleado</title>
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
        <h2>Registrar nuevo empleado</h2>
        <p>Completá los datos del empleado para agregarlo al sistema.</p>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert <?= $error ? 'alert-error' : 'alert-success' ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">

            <h4>Datos personales</h4>

            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido</label>
                <input type="text" id="apellido" name="apellido" placeholder="Apellido" required>
            </div>

            <div class="form-group">
                <label for="id_especialidad">Especialidad</label>
                <select id="id_especialidad" name="id_especialidad" required>
                    <option value="">Seleccione especialidad</option>
                    <?php foreach ($especialidades as $esp): ?>
                        <option value="<?= $esp['id_especialidad'] ?>">
                            <?= htmlspecialchars($esp['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <h4 class="mt-2">Datos de acceso al sistema</h4>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="email@ejemplo.com" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit">Registrar empleado</button>
        </form>
    </div>

    <a href="Listar.php" class="back-link">← Volver al listado</a>
</div>

</body>
</html>